<?php

namespace App\Http\Requests\Admin\ExamQuestion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExamQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'question' => [
                'sometimes',
                'required',
                'string',
            ],

            'type' => [
                'sometimes',
                'required',
                Rule::in([
                    'mcq',
                    'true_false',
                    'short_answer',
                ]),
            ],

            'points' => [
                'sometimes',
                'required',
                'numeric',
                'min:0.01',
            ],

            'order' => [
                'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }
}
