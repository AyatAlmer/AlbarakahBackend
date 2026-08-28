<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerLessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'class_id' => $this->class_id,

            'title' => $this->title,

            'description' => $this->description,

            'video_path' => $this->video_path,

'video_url' => $this->video_path
    ? asset('storage/' . $this->video_path)
    : null,

            'duration_minutes' => $this->duration_minutes,

            'order' => $this->order,

            'published_at' => $this->published_at,

            'status' => $this->published_at
                ? 'published'
                : 'draft',

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
