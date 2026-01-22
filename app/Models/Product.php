<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'hs_code',
        'cas_number',
        'image',
        'name',
        'description',
        'application',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'is_active',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'application' => 'array',
        'meta_title' => 'array',
        'meta_keyword' => 'array',
        'meta_description' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $baseName = $product->name['en'] ?? $product->name['id'] ?? 'product';
                $product->slug = Str::slug($baseName);
                
                // Ensure unique slug
                $count = 1;
                $originalSlug = $product->slug;
                while (static::where('slug', $product->slug)->exists()) {
                    $product->slug = $originalSlug . '-' . $count++;
                }
            }
        });
    }

    // Helper to get localized field
    public function getLocalizedField(string $field, string $locale = 'en'): ?string
    {
        $value = $this->{$field};
        if (is_array($value)) {
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }

    // Scope for active products
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get image URL
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/products/' . $this->image);
        }
        return null;
    }
}
