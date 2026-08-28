<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonAccessResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'lesson_id' => $this->lesson_id,

            'entered_at' => $this->entered_at,

            'exited_at' => $this->exited_at,

            'watched_seconds' => $this->watched_seconds,

            'completed' => $this->completed,
        ];
    }
}
