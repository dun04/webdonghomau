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
}
