<?php

namespace App\Http\Requests\Admin\ClassRoom;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }


    public function rules(): array
    {
        return [

            'course_id' => [
                'sometimes',
                'exists:courses,id',
            ],

            'trainer_id' => [
                'sometimes',
                'exists:users,id',
            ],

            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],


            'description' => [
                'nullable',
                'string',
            ],


            'start_date' => [
                'nullable',
                'date',
            ],


            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],


            'status' => [
                'sometimes',
                Rule::in([
                    'upcoming',
                    'ongoing',
                    'completed',
                    'cancelled',
                ]),
            ],

        ];
    }
}
