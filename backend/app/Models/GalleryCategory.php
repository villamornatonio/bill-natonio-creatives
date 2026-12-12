<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\StorageUrl;

class GalleryCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'cover_image_path',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    public function visibleImages(): HasMany
    {
        return $this->images()->where('is_visible', true);
    }

    public function coverImageUrl(): ?string
    {
        if (! $this->cover_image_path) {
            return $this->visibleImages()->first()?->imageUrl();
        }

        return StorageUrl::resolve($this->cover_image_path);
    }

    protected static function booted(): void
    {
        static::saving(function (GalleryCategory $category): void {
            $category->slug = Str::slug($category->slug ?: $category->name);
        });
    }
}
