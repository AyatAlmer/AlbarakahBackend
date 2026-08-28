<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentExamAttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'exam_id' => $this->exam_id,

            'status' => $this->status,

            'started_at' => $this->started_at,

            'expires_at' => $this->expires_at,

            'submitted_at' => $this->submitted_at,

            'total_marks' => $this->total_marks,

            'obtained_marks' => $this->obtained_marks,

            'remaining_seconds' => $this->expires_at
                ? max(
                    0,
                    now()->diffInSeconds(
                        $this->expires_at,
                        false
                    )
                )
                : null,

            'result' => $this->status === 'graded'
                ? (
                    $this->total_marks > 0
                        ? (
                            ($this->obtained_marks / $this->total_marks) * 100
                        ) >= (float) $this->exam->pass_score
                            ? 'passed'
                            : 'failed'
                        : 'failed'
                )
                : null,
        ];
    }
}
