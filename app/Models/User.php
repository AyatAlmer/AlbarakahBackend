<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
   protected $fillable = [
        'name', 'email', 'password', 'phone', 'role', 'status',
    ];

     public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTrainer(): bool
    {
        return $this->role === 'trainer';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
public function classesTrained()
{
    return $this->hasMany(ClassRoom::class, 'trainer_id');
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class, 'student_id');
}

public function lessonsTrained()
{
    return $this->hasMany(Lesson::class, 'trainer_id');
}

public function lessonAccesses()
{
    return $this->hasMany(LessonAccess::class, 'student_id');
}

public function assignmentsCreated()
{
    return $this->hasMany(Assignment::class, 'trainer_id');
}

public function assignmentSubmissions()
{
    return $this->hasMany(AssignmentSubmission::class, 'student_id');
}

public function examsCreated()
{
    return $this->hasMany(Exam::class, 'created_by');
}

public function examAttempts()
{
    return $this->hasMany(ExamAttempt::class, 'student_id');
}

public function applications()
{
    return $this->hasMany(Application::class, 'student_id');
}

public function reviewedApplications()
{
    return $this->hasMany(Application::class, 'reviewed_by');
}
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
