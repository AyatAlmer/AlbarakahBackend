<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'student' => [
                'id' => $this->student?->id,
                'name' => $this->student?->name,
                'email' => $this->student?->email,
            ],

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'class' => [
                'id' => $this->classRoom?->id,
                'name' => $this->classRoom?->name,
            ],

            'status' => $this->status,
            'enrolled_at' => $this->enrolled_at,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
