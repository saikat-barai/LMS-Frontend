<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPurchase extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_code',
        'product_id',
        'student_id',
        'quantity',
        'unit_price',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_method',
        'payment_status',
        'notes',
        'purchased_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'discount_amount' => 'integer',
            'total_amount' => 'integer',
            'paid_amount' => 'integer',
            'due_amount' => 'integer',
            'purchased_at' => 'datetime',
        ];
    }

    /**
     * Purchased product.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Student who purchased the product.
     *
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Generate a unique product order code (e.g., PRD-26001).
     */
    public static function generateCode(): string
    {
        $prefix = 'PRD-'.date('y');
        $nextId = ((int) static::query()->max('id')) + 1;
        $code = $prefix.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);

        while (static::query()->where('order_code', $code)->exists()) {
            $nextId++;
            $code = $prefix.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
