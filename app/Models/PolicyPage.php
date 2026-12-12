<?php

namespace App\Models;

use App\Enums\ClassStatus;
use Illuminate\Database\Eloquent\Model;

class PolicyPage extends Model
{
    public const string SLUG_TERMS = 'terms-and-conditions';

    public const string SLUG_REFUND = 'refund-policy';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'description',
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
            'status' => ClassStatus::class,
        ];
    }

    /**
     * Retrieve or initialize a managed policy page by slug.
     */
    public static function resolveForEdit(string $slug): self
    {
        $defaults = self::defaultsFor($slug);

        return static::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'title' => $defaults['title'],
                'description' => $defaults['description'],
                'status' => ClassStatus::Active->value,
            ]
        );
    }

    /**
     * Default metadata for each built-in policy slug.
     *
     * @return array{title: string, description: string}
     */
    public static function defaultsFor(string $slug): array
    {
        return match ($slug) {
            self::SLUG_REFUND => [
                'title' => 'Refund Policy',
                'description' => '<p>Write your academy refund eligibility and settlement rules here.</p>',
            ],
            default => [
                'title' => 'Terms & Conditions',
                'description' => '<p>Write your academy terms and conditions here.</p>',
            ],
        };
    }
}
