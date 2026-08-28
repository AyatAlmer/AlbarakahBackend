<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
  protected $fillable = [
        'course_id', 'class_id', 'created_by', 'title', 'description',
        'type', 'duration_minutes', 'pass_score', 'starts_at', 'ends_at', 'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'pass_score' => 'decimal:2',
    ];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

     public function questions()
    {
        return $this->hasMany(ExamQuestion::class);
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function scopeAdmission($query)
    {
        return $query->where('type', 'admission');
    }

    public function scopePublished($query)
{
    return $query->where('status', 'published');
}
}
