<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationQuestion extends Model
{
    protected $fillable = [
        'course_id', 'question', 'type', 'options',
        'is_required', 'order', 'active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'active' => 'boolean',
    ];
     public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function answers()
    {
        return $this->hasMany(ApplicationAnswer::class, 'question_id');
    }
        public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeForCourse($query, $courseId)
    {
        return $query->where(function ($q) use ($courseId) {
            $q->whereNull('course_id')->orWhere('course_id', $courseId);
        });
    }

}
