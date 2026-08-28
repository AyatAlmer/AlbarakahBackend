<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentSubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'assignment_id' => $this->assignment_id,

            'assignment_title' =>
                $this->assignment?->title,

            'file_url' => $this->file_path
                ? asset('storage/' . $this->file_path)
                : null,

            'submitted_at' => $this->submitted_at,

            'status' => $this->status,

            'grade' => $this->grade,

            'feedback' => $this->feedback,
        ];
    }
}
