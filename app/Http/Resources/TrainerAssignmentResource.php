<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainerAssignmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'class_id' => $this->class_id,

            'title' => $this->title,

            'description' => $this->description,

            'file_path' => $this->file_path,

            'file_url' => $this->file_path
                ? asset('storage/' . $this->file_path)
                : null,

            'due_at' => $this->due_at,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
