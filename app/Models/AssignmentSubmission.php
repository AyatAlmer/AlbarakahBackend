<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
   protected $fillable = [
        'assignment_id', 'student_id', 'file_path', 'submitted_at',
        'grade', 'feedback', 'status',
    ];
    protected $casts = [
        'submitted_at' => 'datetime',
        'grade' => 'decimal:2',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
     public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
