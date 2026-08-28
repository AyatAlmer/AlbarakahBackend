<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'class_id', 'trainer_id', 'title', 'description',
        'video_path', 'duration_minutes', 'order', 'published_at',
    ];
    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function accesses()
    {
        return $this->hasMany(LessonAccess::class);
    }
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                      ->where('published_at', '<=', now());
    }
}
