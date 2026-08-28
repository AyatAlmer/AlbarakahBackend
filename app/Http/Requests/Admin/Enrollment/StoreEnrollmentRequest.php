<?php

namespace App\Http\Requests\Admin\Enrollment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }


    public function rules(): array
    {
        return [

            'student_id' => [
                'required',
                'exists:users,id',
            ],


            'course_id' => [
                'required',
                'exists:courses,id',
            ],


            'class_id' => [
                'required',
                'exists:class_rooms,id',
            ],


            'status' => [
                'nullable',
                Rule::in([
                    'active',
                    'completed',
                    'dropped'
                ]),
            ],

        ];
    }
}
