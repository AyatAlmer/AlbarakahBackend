<?php

namespace App\Http\Requests\Student\Application;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() === true;
    }

    public function rules(): array
    {
        return [
            'answers' => [
                'required',
                'array',
                'min:1',
            ],

            'answers.*.question_id' => [
                'required',
                'integer',
                'exists:application_questions,id',
            ],

            'answers.*.answer' => [
                'nullable',
                'string',
            ],
        ];
    }
}
