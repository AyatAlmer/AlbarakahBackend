<?php

namespace App\Http\Requests\Trainer\Assignment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentRequest extends FormRequest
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

            'file' => [
                'sometimes',
                'nullable',
                'file',
                'mimes:pdf',
                'max:20480',
            ],

            'due_at' => [
                'nullable',
                'date',
            ],
        ];
    }
}
