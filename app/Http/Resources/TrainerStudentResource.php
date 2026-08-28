<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerStudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'enrollment_id' => $this->id,

            'student' => [
                'id' => $this->student?->id,
                'name' => $this->student?->name,
                'email' => $this->student?->email,
                'phone' => $this->student?->phone,
            ],

            'status' => $this->status,

            'enrolled_at' => $this->enrolled_at,
        ];
    }
}
