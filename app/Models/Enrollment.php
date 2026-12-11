<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'course_fee',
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
     * Recalculate paid, due, and payment status based on recorded paid payments.
     */
    public function syncPaymentTotals(): void
    {
        $totalPaid = (int) $this->payments()
            ->where('status', 'paid')
            ->sum('amount');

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
}
