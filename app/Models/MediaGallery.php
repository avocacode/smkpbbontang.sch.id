<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaGallery extends Model
{
    protected $fillable = [
        'type',
        'video_url',
        'title',
        'description',
        'category',
        'image_url',
        'event_date',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function getYoutubeIdAttribute()
    {
        if ($this->type !== 'video' || !$this->video_url) {
            return null;
        }
        
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $this->video_url, $match);
        return $match[1] ?? null;
    }
}
