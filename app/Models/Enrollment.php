<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Enrollment extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'enrollment_code',
        'student_id',
        'course_id',
        'billing_type',
        'course_fee',
        'monthly_fee',
        'skipped_months',
        'discount_amount',
        'payable_amount',
        'paid_amount',
        'due_amount',
        'payment_status',
        'status',
        'notes',
        'enrolled_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'course_fee' => 'integer',
            'monthly_fee' => 'integer',
            'skipped_months' => 'array',
            'discount_amount' => 'integer',
            'payable_amount' => 'integer',
            'paid_amount' => 'integer',
            'due_amount' => 'integer',
            'enrolled_at' => 'datetime',
        ];
    }

    /**
     * Student who owns this enrollment.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Course or combo pack enrolled.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Payments applied toward this enrollment.
     *
     * @return HasMany<StudentPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(StudentPayment::class, 'enrollment_id');
    }

    /**
     * Generate a unique enrollment code (e.g., ENR-26001).
     */
    public static function generateCode(): string
    {
        $prefix = 'ENR-'.date('y');
        $nextId = ((int) static::query()->max('id')) + 1;
        $code = $prefix.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);

        while (static::query()->where('enrollment_code', $code)->exists()) {
            $nextId++;
            $code = $prefix.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }

    /**
     * Determine whether this enrollment uses monthly recurring billing.
     */
    public function isMonthly(): bool
    {
        return $this->billing_type === 'monthly';
    }

    /**
     * Effective monthly tuition fee after discount.
     */
    public function effectiveMonthlyPayable(): int
    {
        $base = (int) ($this->monthly_fee > 0 ? $this->monthly_fee : $this->course_fee);

        return max(0, $base - (int) $this->discount_amount);
    }

    /**
     * Distinct paid month labels recorded for this enrollment.
     *
     * @return list<string>
     */
    public function paidMonths(): array
    {
        return $this->payments()
            ->where('status', 'paid')
            ->whereNotNull('payment_month')
            ->orderBy('paid_at')
            ->pluck('payment_month')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Skipped / break month labels ("F Y") for recurring monthly enrollments.
     *
     * @return list<string>
     */
    public function skippedMonths(): array
    {
        $raw = is_array($this->skipped_months) ? $this->skipped_months : [];

        return array_values(array_unique(array_filter(array_map(
            fn ($item): string => trim((string) $item),
            $raw
        ))));
    }

    /**
     * Build complete month-by-month billing ledger for a recurring monthly enrollment.
     *
     * @return list<array{month: string, short_month: string, ym: string, fee: int, paid: int, due: int, status: string}>
     */
    public function monthlyLedger(?Carbon $upTo = null): array
    {
        if (! $this->isMonthly()) {
            return [];
        }

        $monthlyFee = $this->effectiveMonthlyPayable();
        $paidPayments = $this->payments()
            ->where('status', 'paid')
            ->whereNotNull('payment_month')
            ->get();

        $paidByMonth = [];
        foreach ($paidPayments as $payment) {
            $label = trim((string) $payment->payment_month);
            if ($label !== '') {
                $paidByMonth[$label] = ($paidByMonth[$label] ?? 0) + (int) $payment->amount;
            }
        }

        $skippedSet = $this->skippedMonths();
        $currentMonthEnd = ($upTo ? $upTo->copy() : now())->startOfMonth();
        $start = ($this->enrolled_at ? $this->enrolled_at->copy() : now())->startOfMonth();
        $end = $currentMonthEnd->copy();

        foreach (array_merge(array_keys($paidByMonth), $skippedSet) as $monthLabel) {
            try {
                $parsed = Carbon::createFromFormat('!F Y', $monthLabel);
                if ($parsed instanceof Carbon) {
                    $parsedStart = $parsed->startOfMonth();
                    if ($parsedStart->lt($start)) {
                        $start = $parsedStart->copy();
                    }
                    if ($parsedStart->gt($end)) {
                        $end = $parsedStart->copy();
                    }
                }
            } catch (\Throwable) {
                // Ignore unparseable custom labels
            }
        }

        $ledger = [];
        $cursor = $start->copy();
        $guard = 0;

        while ($cursor->lte($end) && $guard < 60) {
            $label = $cursor->format('F Y');
            $paid = (int) ($paidByMonth[$label] ?? 0);
            $isSkipped = in_array($label, $skippedSet, true);

            if ($isSkipped) {
                $status = 'skipped';
                $fee = 0;
                $due = 0;
            } elseif ($monthlyFee === 0 || $paid >= $monthlyFee) {
                $status = 'paid';
                $fee = $monthlyFee;
                $due = 0;
            } elseif ($paid > 0) {
                $status = 'partial';
                $fee = $monthlyFee;
                $due = max(0, $monthlyFee - $paid);
            } else {
                $status = 'due';
                $fee = $monthlyFee;
                $due = $monthlyFee;
            }

            $ledger[] = [
                'month' => $label,
                'short_month' => $cursor->format('M Y'),
                'ym' => $cursor->format('Y-m'),
                'fee' => $fee,
                'paid' => $paid,
                'due' => $due,
                'status' => $status,
            ];

            $cursor->addMonth();
            $guard++;
        }

        return $ledger;
    }

    /**
     * Months currently showing unpaid or partial balance.
     *
     * @return list<array{month: string, short_month: string, ym: string, fee: int, paid: int, due: int, status: string}>
     */
    public function dueMonths(): array
    {
        return array_values(array_filter(
            $this->monthlyLedger(),
            fn (array $row): bool => in_array($row['status'], ['due', 'partial'], true) && $row['due'] > 0
        ));
    }

    /**
     * Recalculate paid, due, and payment status based on recorded paid payments.
     */
    public function syncPaymentTotals(): void
    {
        $totalPaid = (int) $this->payments()
            ->where('status', 'paid')
            ->sum('amount');

        if ($this->isMonthly()) {
            $ledger = $this->monthlyLedger();
            $due = array_sum(array_column($ledger, 'due'));
            $hasPartial = collect($ledger)->contains(fn (array $row): bool => $row['status'] === 'partial');

            $paymentStatus = 'due';
            if ($due === 0) {
                $paymentStatus = 'paid';
            } elseif ($totalPaid > 0 || $hasPartial) {
                $paymentStatus = 'partial';
            }

            $this->update([
                'paid_amount' => $totalPaid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
            ]);

            return;
        }

        $payable = (int) $this->payable_amount;
        $due = max(0, $payable - $totalPaid);

        $paymentStatus = 'due';
        if ($due === 0 && $payable > 0) {
            $paymentStatus = 'paid';
        } elseif ($totalPaid > 0 && $due > 0) {
            $paymentStatus = 'partial';
        } elseif ($payable === 0) {
            $paymentStatus = 'paid';
        }

        $this->update([
            'paid_amount' => $totalPaid,
            'due_amount' => $due,
            'payment_status' => $paymentStatus,
        ]);
    }

    /**
     * Sync paid, due, and payment status for active monthly recurring enrollments.
     */
    public static function syncActiveMonthlyTotals(?int $courseId = null): void
    {
        $query = static::query()
            ->where('billing_type', 'monthly')
            ->where('status', 'active')
            ->with('payments');

        if ($courseId !== null) {
            $query->where('course_id', $courseId);
        }

        $query->get()->each(function (self $enrollment): void {
            $enrollment->syncPaymentTotals();
        });
    }
}
