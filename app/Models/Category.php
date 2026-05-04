<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner',
        'image',
        'status',
    ];

    public static function generateSlug(string $name): string
    {
        return Str::slug($name);
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            if (empty($category->slug) && ! empty($category->name)) {
                $category->slug = static::generateSlug($category->name);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}