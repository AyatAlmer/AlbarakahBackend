<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerExamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'course_id' => $this->course_id,

            'class_id' => $this->class_id,

            'title' => $this->title,

            'description' => $this->description,

            'type' => $this->type,

            'duration_minutes' => $this->duration_minutes,

            'pass_score' => $this->pass_score,

            'starts_at' => $this->starts_at,

            'ends_at' => $this->ends_at,

            'status' => $this->status,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
