<?php

namespace App\Http\Requests\Admin\ExamQuestion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExamQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'question' => [
                'required',
                'string',
            ],

            'type' => [
                'required',
                Rule::in([
                    'mcq',
                    'true_false',
                    'short_answer',
                ]),
            ],

            'points' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }
}
