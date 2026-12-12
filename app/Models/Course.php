<?php

namespace App\Models;

use App\Enums\ClassStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'delivery_mode',
        'billing_type',
        'duration_label',
        'class_id',
        'batch_id',
        'title',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'regular_price',
        'sale_price',
        'combo_items',
        'is_featured',
        'sort_order',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'regular_price' => 'integer',
            'sale_price' => 'integer',
            'combo_items' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'status' => ClassStatus::class,
        ];
    }

    /**
     * Academic class this course/combo belongs to.
     *
     * @return BelongsTo<AcademicClass, $this>
     */
    public function academicClass(): BelongsTo
    {
        return $this->belongsTo(AcademicClass::class, 'class_id');
    }

    /**
     * Target batch this course/combo belongs to.
     *
     * @return BelongsTo<Batch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Subjects assigned to this course/combo.
     *
     * @return BelongsToMany<Subject, $this>
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'course_subject', 'course_id', 'subject_id')
            ->withTimestamps();
    }

    /**
     * Instructors assigned to this course/combo.
     *
     * @return BelongsToMany<Admin, $this>
     */
    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(Admin::class, 'course_instructor', 'course_id', 'admin_id')
            ->withTimestamps();
    }

    /**
     * Enrollments for this course/combo.
     *
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    /**
     * Class schedules assigned to this course/combo.
     *
     * @return HasMany<ClassSchedule, $this>
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class, 'course_id');
    }

    /**
     * Get the public thumbnail URL, if present.
     */
    public function thumbnailUrl(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        return asset($this->thumbnail);
    }

    /**
     * Determine whether this record is a combo pack.
     */
    public function isCombo(): bool
    {
        return $this->type === 'combo';
    }

    /**
     * Determine whether this record uses monthly recurring tuition.
     */
    public function isMonthly(): bool
    {
        return $this->billing_type === 'monthly';
    }

    /**
     * Price unit suffix for display (/mo or empty).
     */
    public function billingSuffix(): string
    {
        return $this->isMonthly() ? '/mo' : '';
    }

    /**
     * Human-readable billing type label.
     */
    public function billingLabel(): string
    {
        return $this->isMonthly() ? 'Monthly Recurring' : 'One-Time Package';
    }

    /**
     * Effective selling price (sale price if set, otherwise regular price).
     */
    public function effectivePrice(): int
    {
        if ($this->sale_price !== null) {
            return (int) $this->sale_price;
        }

        return (int) $this->regular_price;
    }

    /**
     * Discount savings amount in BDT.
     */
    public function savingsAmount(): int
    {
        $regular = (int) $this->regular_price;
        $effective = $this->effectivePrice();

        return $regular > $effective ? ($regular - $effective) : 0;
    }
}
