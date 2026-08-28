<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAssignmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'description' => $this->description,

            'file_url' => $this->file_path
                ? asset('storage/' . $this->file_path)
                : null,

            'due_at' => $this->due_at,

            'submission' => $this->when(
                isset($this->student_submission),
                function () {
                    return $this->student_submission
                        ? [
                            'id' =>
                                $this->student_submission->id,
                            'status' =>
                                $this->student_submission->status,
                            'submitted_at' =>
                                $this->student_submission->submitted_at,
                            'grade' =>
                                $this->student_submission->grade,
                            'feedback' =>
                                $this->student_submission->feedback,
                        ]
                        : null;
                }
            ),
        ];
    }
}
