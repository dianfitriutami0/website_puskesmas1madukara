<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationalVideo extends Model
{
    protected $fillable = ['title', 'youtube_url', 'is_featured', 'sort_order'];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function getYoutubeIdAttribute(): ?string
    {
        preg_match('/^.*(youtu\.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/', $this->youtube_url, $matches);
        return (isset($matches[2]) && strlen($matches[2]) === 11) ? $matches[2] : null;
    }
}