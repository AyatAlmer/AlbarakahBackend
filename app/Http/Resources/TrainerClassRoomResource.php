<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerClassRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,

            'description' => $this->description,

            'start_date' => $this->start_date,

            'end_date' => $this->end_date,

            'status' => $this->status,

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'students_count' => $this->enrollments_count,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
