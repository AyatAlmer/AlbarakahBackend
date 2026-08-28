<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentLessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'description' => $this->description,

            'video_url' => $this->video_path
                ? asset('storage/' . $this->video_path)
                : null,

            'duration_minutes' => $this->duration_minutes,

            'order' => $this->order,

            'published_at' => $this->published_at,

            'access' => $this->when(
                isset($this->student_access),
                function () {
                    return $this->student_access
                        ? new LessonAccessResource(
                            $this->student_access
                        )
                        : null;
                }
            ),
        ];
    }
}
