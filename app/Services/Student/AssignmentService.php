<?php

namespace App\Services\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Repositories\Student\AssignmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AssignmentService
{
    public function __construct(
        protected AssignmentRepository $repository
    ) {}

    public function getMyAssignments(
        int $studentId
    ): LengthAwarePaginator {
        return $this->repository->getMyAssignments(
            $studentId
        );
    }

    public function getAssignment(
        int $studentId,
        Assignment $assignment
    ): Assignment {
        $this->ensureStudentBelongsToClass(
            $studentId,
            $assignment->class_id
        );

        $assignment = $this->repository->findAssignment(
            $assignment->id
        );

        $submission =
            $this->repository->findExistingSubmission(
                $studentId,
                $assignment->id
            );

        $assignment->student_submission = $submission;

        return $assignment;
    }

    public function submit(
        int $studentId,
        Assignment $assignment,
        $file
    ): AssignmentSubmission {
        $this->ensureStudentBelongsToClass(
            $studentId,
            $assignment->class_id
        );

        $existing =
            $this->repository->findExistingSubmission(
                $studentId,
                $assignment->id
            );

        if ($existing) {
            throw ValidationException::withMessages([
                'assignment' => [
                    'You have already submitted this assignment.'
                ],
            ]);
        }

        $path = $file->store(
            'assignments/submissions',
            'public'
        );

        $isLate = $assignment->due_at !== null
            && now()->gt($assignment->due_at);

        return $this->repository->createSubmission([
            'assignment_id' => $assignment->id,
            'student_id' => $studentId,
            'file_path' => $path,
            'submitted_at' => now(),
            'status' => $isLate
                ? 'late'
                : 'submitted',
        ]);
    }

    public function getSubmission(
        int $studentId,
        AssignmentSubmission $submission
    ): AssignmentSubmission {
        return $this->repository->findSubmission(
            $studentId,
            $submission->id
        );
    }

    protected function ensureStudentBelongsToClass(
        int $studentId,
        int $classId
    ): void {
        $exists = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('class_id', $classId)
            ->where('status', 'active')
            ->exists();

        if (!$exists) {
            abort(404);
        }
    }
}
