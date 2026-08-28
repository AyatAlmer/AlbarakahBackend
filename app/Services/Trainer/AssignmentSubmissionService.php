<?php

namespace App\Services\Trainer;

use App\Models\AssignmentSubmission;
use App\Repositories\Trainer\AssignmentRepository;
use Illuminate\Validation\ValidationException;

class AssignmentSubmissionService
{
    public function __construct(
        protected AssignmentRepository $assignmentRepository
    ) {}

    public function grade(
        int $trainerId,
        AssignmentSubmission $submission,
        float $grade,
        ?string $feedback
    ): AssignmentSubmission {
        $assignment = $submission->assignment;

        if ($assignment->trainer_id !== $trainerId) {
            abort(404);
        }

        $submission->update([
            'grade' => $grade,
            'feedback' => $feedback,
            'status' => 'graded',
        ]);

        return $submission->refresh();
    }
}
