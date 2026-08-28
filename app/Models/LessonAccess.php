<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonAccess extends Model
{
   protected $fillable = [
        'lesson_id', 'student_id', 'entered_at', 'exited_at',
        'watched_seconds', 'completed',
    ];

    protected $casts = [
        'entered_at' => 'datetime',
        'exited_at' => 'datetime',
        'completed' => 'boolean',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
