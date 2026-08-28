<?php

namespace App\Http\Requests\Student\Exam;

use Illuminate\Foundation\Http\FormRequest;

class SubmitCourseExamRequest extends FormRequest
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
            ],

            'answers.*.question_id' => [
                'required',
                'integer',
                'exists:exam_questions,id',
            ],

            'answers.*.selected_option_id' => [
                'nullable',
                'integer',
                'exists:question_options,id',
            ],

            'answers.*.answer_text' => [
                'nullable',
                'string',
            ],
        ];
    }
}
