<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'class_id', 'trainer_id', 'title', 'description',
        'file_path', 'due_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }
     public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }
    public function scopeOverdue($query)
    {
        return $query->whereNotNull('due_at')->where('due_at', '<', now());
    }
}
