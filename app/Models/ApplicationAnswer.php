<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationAnswer extends Model
{
   protected $fillable = [
        'application_form_id', 'question_id', 'answer',
    ];

    public function form()
    {
        return $this->belongsTo(ApplicationForm::class, 'application_form_id');
    }
        public function question()
    {
        return $this->belongsTo(ApplicationQuestion::class, 'question_id');
    }
}
