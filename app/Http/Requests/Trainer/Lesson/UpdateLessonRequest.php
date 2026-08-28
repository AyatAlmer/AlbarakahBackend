<?php

namespace App\Http\Requests\Trainer\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTrainer() === true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

         'video' => [
    'sometimes',
    'nullable',
    'file',
    'mimes:mp4,mov,webm',
    'max:512000',
],

            'duration_minutes' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'order' => [
                'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }
}
