<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
      protected $fillable = [
        'name', 'description', 'duration', 'status',
    ];

    public function classes()
    {
        return $this->hasMany(ClassRoom::class); 
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function applicationQuestions()
    {
        return $this->hasMany(ApplicationQuestion::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
