<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPayment extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'invoice_no',
        'student_id',
        'enrollment_id',
        'course_id',
        'amount',
        'payment_method',
        'payment_month',
        'transaction_id',
        'status',
        'notes',
        'paid_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Student who made the payment.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Related course enrollment, if applicable.
     *
     * @return BelongsTo<Enrollment, $this>
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id');
    }

    /**
     * Related course or combo, if applicable.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Generate a unique invoice number (e.g., INV-2026-1001).
     */
    public static function generateInvoiceNo(): string
    {
        $prefix = 'INV-'.date('Y').'-';
        $nextNumber = 1001 + (int) static::query()->max('id');
        $invoice = $prefix.$nextNumber;

        while (static::query()->where('invoice_no', $invoice)->exists()) {
            $nextNumber++;
            $invoice = $prefix.$nextNumber;
        }

        return $invoice;
    }
}
