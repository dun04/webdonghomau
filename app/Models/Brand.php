<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'country',
        'line',
        'note',
        'image',
        'status',
    ];

    public static function generateSlug(string $name): string
    {
        return Str::slug($name);
    }

    protected static function booted(): void
    {
        static::saving(function (Brand $brand): void {
            if (empty($brand->slug) && ! empty($brand->name)) {
                $brand->slug = static::generateSlug($brand->name);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems()
    {
        return $this->hasManyThrough(OrderItem::class, Product::class, 'brand_id', 'product_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getImageUrlAttribute(): string
    {
        return static::resolveImagePath($this->image);
    }

    public static function resolveImagePath(?string $image): string
    {
        $imagePath = trim((string) $image);

        if ($imagePath === '') {
            return '';
        }

        $normalizedPath = str_replace('\\', '/', $imagePath);

        if (preg_match('/^https?:\/\//i', $normalizedPath) === 1 || str_starts_with($normalizedPath, '/')) {
            return $normalizedPath;
        }

        if (str_starts_with($normalizedPath, 'public/')) {
            $normalizedPath = substr($normalizedPath, 7);
        }

        if (str_starts_with($normalizedPath, 'storage/')) {
            return '/' . ltrim($normalizedPath, '/');
        }

        return '/storage/' . ltrim($normalizedPath, '/');
    }
}
