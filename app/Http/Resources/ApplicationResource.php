<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'student' => [
                'id' => $this->student?->id,
                'name' => $this->student?->name,
                'email' => $this->student?->email,
                'phone' => $this->student?->phone,
            ],

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'status' => $this->status,

            'admin_notes' => $this->admin_notes,

            'reviewed_by' => $this->reviewed_by,
            'reviewed_at' => $this->reviewed_at,

            'form' => $this->when(
                $this->relationLoaded('form'),
                function () {
                    return [
                        'id' => $this->form?->id,
                        'status' => $this->form?->status,
                        'submitted_at' => $this->form?->submitted_at,

                        'answers' => $this->form
                            ? $this->form->answers->map(
                                function ($answer) {
                                    return [
                                        'id' => $answer->id,

                                        'question' => [
                                            'id' =>
                                                $answer->question?->id,
                                            'question' =>
                                                $answer->question?->question,
                                            'type' =>
                                                $answer->question?->type,
                                        ],

                                        'answer' =>
                                            $answer->answer,
                                    ];
                                }
                            )->values()
                            : [],
                    ];
                }
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
