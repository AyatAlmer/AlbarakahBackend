<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
   protected $fillable = [
        'exam_id', 'student_id', 'started_at', 'expires_at',
        'submitted_at', 'status', 'total_marks', 'obtained_marks',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'submitted_at' => 'datetime',
        'total_marks' => 'decimal:2',
        'obtained_marks' => 'decimal:2',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }

   public function isExpired(): bool
{
    return $this->expires_at !== null
        && now()->greaterThanOrEqualTo($this->expires_at);
}

public function isInProgress(): bool
{
    return $this->status === 'in_progress';
}

}
