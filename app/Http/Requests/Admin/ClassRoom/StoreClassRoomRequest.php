<?php

namespace App\Http\Requests\Admin\ClassRoom;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }


    public function rules(): array
    {
        return [
            'course_id' => [
                'required',
                'exists:courses,id',
            ],

            'trainer_id' => [
                'required',
                'exists:users,id',
            ],

            'name' => [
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
                'required',
                Rule::in([
                    'upcoming',
                    'ongoing',
                    'completed',
                    'cancelled',
                ]),
            ],
        ];
    }


    protected function passedValidation()
    {
        $trainer = \App\Models\User::find(
            $this->trainer_id
        );


        if (!$trainer || !$trainer->isTrainer()) {

            abort(422, 'Selected user is not a trainer.');

        }
    }
}
