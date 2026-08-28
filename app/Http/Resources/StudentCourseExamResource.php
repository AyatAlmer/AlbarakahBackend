<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentCourseExamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'course' => [
                'id' => $this->course?->id,
                'name' => $this->course?->name,
            ],

            'class_id' => $this->class_id,

            'title' => $this->title,

            'description' => $this->description,

            'duration_minutes' => $this->duration_minutes,

            'pass_score' => $this->pass_score,

            'starts_at' => $this->starts_at,

            'ends_at' => $this->ends_at,

            'status' => $this->status,

            'questions' => $this->whenLoaded(
                'questions',
                function () {
                    return $this->questions
                        ->sortBy('order')
                        ->values()
                        ->map(function ($question) {
                            return [
                                'id' => $question->id,
                                'question' => $question->question,
                                'type' => $question->type,
                                'points' => $question->points,
                                'order' => $question->order,

                                'options' => $question->options
                                    ->map(function ($option) {
                                        return [
                                            'id' => $option->id,
                                            'option_text' =>
                                                $option->option_text,
                                        ];
                                    })
                                    ->values(),
                            ];
                        });
                }
            ),
        ];
    }
}
