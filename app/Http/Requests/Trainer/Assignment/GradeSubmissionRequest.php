<?php

namespace App\Http\Requests\Trainer\Assignment;

use Illuminate\Foundation\Http\FormRequest;

class GradeSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTrainer() === true;
    }

    public function rules(): array
    {
        return [
            'grade' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'feedback' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }
}
