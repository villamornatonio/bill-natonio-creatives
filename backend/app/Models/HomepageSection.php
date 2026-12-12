<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomepageSection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'section_key',
        'section_type',
        'title',
        'content',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'content' => 'json',
        'is_visible' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Scope to only visible sections
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope ordered by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Get a section by key
     */
    public static function getByKey(string $key)
    {
        return self::where('section_key', $key)->visible()->first();
    }
}
