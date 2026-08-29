<?php

namespace App\Http\Requests\Trainer\QuestionOption;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTrainer() === true;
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
