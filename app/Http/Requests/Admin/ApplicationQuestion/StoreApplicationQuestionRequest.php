<?php

namespace App\Http\Requests\Admin\ApplicationQuestion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationQuestionRequest extends FormRequest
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
                    'text',
                    'textarea',
                    'select',
                    'radio',
                    'checkbox',
                    'file',
                ]),
            ],

            'options' => [
                'nullable',
                'array',
            ],

            'options.*' => [
                'string',
                'max:255',
            ],

            'is_required' => [
                'boolean',
            ],

            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'active' => [
                'boolean',
            ],
        ];
    }
}
