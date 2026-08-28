<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'enrollment_id' => $this->id,

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'class' => [
                'id' => $this->classRoom?->id,
                'name' => $this->classRoom?->name,
                'description' => $this->classRoom?->description,
                'start_date' => $this->classRoom?->start_date,
                'end_date' => $this->classRoom?->end_date,
                'status' => $this->classRoom?->status,
            ],

            'trainer' => [
                'id' => $this->classRoom?->trainer?->id,
                'name' => $this->classRoom?->trainer?->name,
            ],

            'enrollment_status' => $this->status,
            'enrolled_at' => $this->enrolled_at,
        ];
    }
}
