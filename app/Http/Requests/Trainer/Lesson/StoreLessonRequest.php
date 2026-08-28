<?php

namespace App\Http\Requests\Trainer\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTrainer() === true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

'video' => [
    'required',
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
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }
}
