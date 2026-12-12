<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Support\StorageUrl;

class GalleryImage extends Model
{
    protected $fillable = [
        'gallery_category_id',
        'image_path',
        'alt_text',
        'caption',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function imageUrl(): string
    {
        return (string) StorageUrl::resolve($this->image_path);
    }
}
