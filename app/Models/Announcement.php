<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category_id',
        'content_type',
        'excerpt',
        'infographic_stat',
        'read_time',
        'related_service',
        'content',
        'tips',
        'image_key',
        'image_path',
        'show_in_slider',
        'is_urgent',
        'published_date',
        'effective_date',
        'expiry_date',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'show_in_slider' => 'boolean',
            'is_urgent' => 'boolean',
            'published_date' => 'date',
            'effective_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ContentCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Find uploaded image or matching image in public/images/
    public function imageUrl(): ?string
    {
        if (!empty($this->image_path) && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        if (!empty($this->image_key)) {
            $extensions = ['jpg', 'jpeg', 'png', 'webp'];
            foreach ($extensions as $ext) {
                $relative = 'images/' . $this->image_key . '.' . $ext;
                if (file_exists(public_path($relative))) {
                    return asset($relative);
                }
            }
        }

        return null;
    }

    public function typeLabel(): string
    {
        return $this->content_type === 'memo' ? 'Clinic Memo' : 'Health Infographic';
    }
}
