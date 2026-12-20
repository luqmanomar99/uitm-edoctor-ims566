<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Student Health Announcement / Guide article.
 */
class Announcement extends Model
{
    protected $fillable = [
        'title',
        'category',
        'excerpt',
        'infographic_stat',
        'read_time',
        'related_service',
        'content',
        'tips',
        'image_key',
        'show_in_slider',
        'published_date',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'show_in_slider' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
