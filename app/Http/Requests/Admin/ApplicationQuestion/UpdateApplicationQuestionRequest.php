<?php

namespace App\Http\Requests\Admin\ApplicationQuestion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationQuestionRequest extends FormRequest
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
                'sometimes',
                'boolean',
            ],

            'order' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
