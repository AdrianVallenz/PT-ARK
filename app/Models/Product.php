<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'description', 'features', 'image_url', 'gallery', 'pin_order', 'product_url'])]
class Product extends Model
{
    /**
     * Get all images (primary + gallery) as array up to 10 photos.
     */
    public function getGalleryArrayAttribute(): array
    {
        $images = [];
        if (!empty($this->image_url)) {
            $images[] = $this->image_url;
        }

        if (!empty($this->gallery)) {
            $extra = is_array($this->gallery) ? $this->gallery : json_decode($this->gallery, true);
            if (is_array($extra)) {
                foreach ($extra as $img) {
                    if (!empty($img) && !in_array($img, $images)) {
                        $images[] = $img;
                    }
                }
            }
        }

        return array_slice($images, 0, 10);
    }
    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Boot function to generate slug on save.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
    }

    /**
     * Get features as array.
     */
    public function getFeaturesArrayAttribute(): array
    {
        if (empty($this->features)) {
            return [];
        }
        
        $decoded = json_decode($this->features, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // fallback to splitting lines
        return array_filter(array_map('trim', explode("\n", $this->features)));
    }

    /**
     * Relationship to categories (Many-to-Many).
     */
    public function categories()
    {
        return $this->belongsToMany(ProductCategory::class, 'product_category');
    }
}
