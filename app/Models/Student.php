<?php

namespace App\Models;

use App\Enums\ClassStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_code',
        'name',
        'phone',
        'guardian_phone',
        'whatsapp_number',
        'email',
        'date_of_birth',
        'gender',
        'class_id',
        'batch_id',
        'institution',
        'address',
        'profile_image',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'password' => 'hashed',
            'status' => ClassStatus::class,
        ];
    }

    /**
     * Academic class this student belongs to.
     *
     * @return BelongsTo<AcademicClass, $this>
     */
    public function academicClass(): BelongsTo
    {
        return $this->belongsTo(AcademicClass::class, 'class_id');
    }

    /**
     * Target batch this student belongs to.
     *
     * @return BelongsTo<Batch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Course and combo enrollments for this student.
     *
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /**
     * Courses and combos enrolled by this student.
     *
     * @return BelongsToMany<Course, $this>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments', 'student_id', 'course_id')
            ->withPivot([
                'enrollment_code',
                'course_fee',
                'discount_amount',
                'payable_amount',
                'paid_amount',
                'due_amount',
                'payment_status',
                'status',
                'enrolled_at',
            ])
            ->withTimestamps();
    }

    /**
     * Payment records made by this student.
     *
     * @return HasMany<StudentPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(StudentPayment::class, 'student_id');
    }

    /**
     * Physical / academy products purchased by this student.
     *
     * @return HasMany<ProductPurchase, $this>
     */
    public function productPurchases(): HasMany
    {
        return $this->hasMany(ProductPurchase::class, 'student_id');
    }

    /**
     * Get the public profile image URL, if present.
     */
    public function profileImageUrl(): ?string
    {
        if (! $this->profile_image) {
            return null;
        }

        return asset($this->profile_image);
    }

    /**
     * Generate a clean WhatsApp chat URL.
     */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->whatsapp_number);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            $digits = '88'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * Generate the next unique Student ID code (e.g., ZA-26001).
     */
    public static function generateStudentCode(): string
    {
        $prefix = 'ZA-'.date('y');
        $latestId = ((int) static::query()->max('id')) + 1;
        $code = $prefix.str_pad((string) $latestId, 3, '0', STR_PAD_LEFT);

        while (static::query()->where('student_code', $code)->exists()) {
            $latestId++;
            $code = $prefix.str_pad((string) $latestId, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
