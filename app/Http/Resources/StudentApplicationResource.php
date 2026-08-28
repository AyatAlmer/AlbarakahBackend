<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'status' => $this->status,

            'admin_notes' => $this->admin_notes,

            'reviewed_at' => $this->reviewed_at,

            'form' => $this->when(
                $this->relationLoaded('form'),
                function () {
                    return [
                        'id' => $this->form?->id,
                        'status' => $this->form?->status,
                        'submitted_at' => $this->form?->submitted_at,
                    ];
                }
            ),

            'created_at' => $this->created_at,
        ];
    }
}
