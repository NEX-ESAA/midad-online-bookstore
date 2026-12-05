<?php

namespace App\Models;

use App\Support\ArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'author', 'publisher', 'isbn', 'description', 'language',
        'pages', 'published_year', 'price', 'stock', 'low_stock_threshold', 'cover', 'is_active', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating_avg' => 'float',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Book $book) {
            $book->search_text = ArabicText::normalize(implode(' ', array_filter([
                $book->title, $book->author, $book->isbn, $book->publisher,
                $book->category?->name, $book->category?->getTranslation('name', 'en'), $book->description,
            ])));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'low_stock_threshold');
    }

    /** Every word must appear somewhere in the normalized search text. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $words = array_filter(explode(' ', ArabicText::normalize($term)));
        foreach ($words as $word) {
            $query->whereRaw("search_text LIKE ? ESCAPE '\\'", ['%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $word).'%']);
        }

        return $query;
    }

    public function coverUrl(): string
    {
        if (! $this->cover) {
            return asset('images/covers/placeholder.svg');
        }

        return str_starts_with($this->cover, 'images/') ? asset($this->cover) : Storage::disk('public')->url($this->cover);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    public function refreshRating(): void
    {
        $stats = $this->reviews()->where('is_approved', true)->selectRaw('avg(rating) as avg, count(*) as cnt')->first();
        $this->forceFill(['rating_avg' => round((float) $stats->avg, 2), 'rating_count' => (int) $stats->cnt])->saveQuietly();
    }
}
