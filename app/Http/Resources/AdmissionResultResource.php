<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdmissionResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $percentage = $this->total_marks > 0
            ? round(
                ($this->obtained_marks / $this->total_marks) * 100,
                2
            )
            : 0;

        $passed = $percentage >= (float) $this->exam->pass_score;

        return [
            'attempt_id' => $this->id,

            'student' => [
                'id' => $this->student?->id,
                'name' => $this->student?->name,
                'email' => $this->student?->email,
            ],

            'exam' => [
                'id' => $this->exam?->id,
                'title' => $this->exam?->title,
                'course_id' => $this->exam?->course_id,
                'course_name' => $this->exam?->course?->name,
                'pass_score' => $this->exam?->pass_score,
            ],

            'status' => $this->status,

            'started_at' => $this->started_at,
            'submitted_at' => $this->submitted_at,
            'expires_at' => $this->expires_at,

            'total_marks' => $this->total_marks,
            'obtained_marks' => $this->obtained_marks,

            'percentage' => $percentage,

            'result' => $passed
                ? 'passed'
                : 'failed',
        ];
    }
}
