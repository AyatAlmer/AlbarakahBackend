<?php

namespace App\Http\Requests\Admin\ClassRoom;

use Illuminate\Foundation\Http\FormRequest;

class AssignTrainerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }


    public function rules(): array
    {
        return [

            'trainer_id' => [
                'required',
                'exists:users,id'
            ]

        ];
    }
}
