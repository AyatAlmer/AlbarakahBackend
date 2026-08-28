<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
   protected $fillable = [
        'student_id', 'course_id', 'status', 'reviewed_by',
        'reviewed_at', 'admin_notes',
    ];
    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
     public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function form()
    {
        return $this->hasOne(ApplicationForm::class);
    }
}
