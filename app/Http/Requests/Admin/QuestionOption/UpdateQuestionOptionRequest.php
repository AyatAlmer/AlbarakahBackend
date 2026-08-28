<?php

namespace App\Http\Requests\Admin\QuestionOption;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'option_text' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'is_correct' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
