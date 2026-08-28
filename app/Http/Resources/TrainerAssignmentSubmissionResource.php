<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerAssignmentSubmissionResource extends JsonResource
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

            'file_path' => $this->file_path,

            'file_url' => $this->file_path
                ? asset('storage/' . $this->file_path)
                : null,

            'submitted_at' => $this->submitted_at,

            'status' => $this->status,

            'grade' => $this->grade,

            'feedback' => $this->feedback,

            'created_at' => $this->created_at,
        ];
    }
}
