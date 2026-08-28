<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $fillable = [
        'course_id', 'trainer_id', 'name', 'description',
        'start_date', 'end_date', 'status',
    ];

    protected $casts = [
    'start_date' => 'date',
    'end_date' => 'date',
];
        public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }


    public function enrollments()
{
    return $this->hasMany(Enrollment::class, 'class_id');
}

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'class_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'class_id');
    }
    public function exams()
    {
        return $this->hasMany(Exam::class, 'class_id');
    }
}


