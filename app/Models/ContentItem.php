<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentItem extends Model
{
    protected $fillable = [
        'section', 'title', 'subtitle', 'description', 'icon', 'image',
        'url', 'secondary_url', 'meta', 'sort_order', 'is_visible',
    ];

    protected function casts(): array
    {
        return ['meta' => 'array', 'is_visible' => 'boolean'];
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeForSection($query, string $section)
    {
        return $query->where('section', $section)->orderBy('sort_order')->latest();
    }
}
