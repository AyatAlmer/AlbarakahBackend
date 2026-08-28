<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdmissionCandidateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'application_id' => $this->id,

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

            'created_at' => $this->created_at,
        ];
    }
}
