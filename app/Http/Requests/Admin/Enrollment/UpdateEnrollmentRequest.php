<?php

namespace App\Http\Requests\Admin\Enrollment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEnrollmentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }


    public function rules(): array
    {
        return [

            'status' => [
                'sometimes',
                Rule::in([
                    'active',
                    'completed',
                    'dropped'
                ]),
            ],

        ];
    }
}
