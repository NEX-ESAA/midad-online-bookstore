<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class Category extends Model
{
    use Translatable;

    protected $fillable = ['name', 'slug', 'description', 'icon', 'color', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getTranslatableAttributes(): array
    {
        return ['name', 'description'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function label(): string
    {
        return $this->getTranslation('name') ?? $this->name;
    }

    public function iconUrl(): string
    {
        return asset('images/icons/'.($this->icon ?: 'default').'.svg');
    }
}
