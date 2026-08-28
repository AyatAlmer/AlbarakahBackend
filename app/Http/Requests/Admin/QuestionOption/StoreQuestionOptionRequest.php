<?php

namespace App\Http\Requests\Admin\QuestionOption;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'option_text' => [
                'required',
                'string',
                'max:255',
            ],

            'is_correct' => [
                'boolean',
            ],
        ];
    }
}
