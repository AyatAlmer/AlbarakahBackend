<?php

namespace App\Repositories\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AssignmentRepository
{
    public function getMyAssignments(
        int $studentId
    ): LengthAwarePaginator {
        $enrollment = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->firstOrFail();

        return Assignment::query()
            ->where('class_id', $enrollment->class_id)
            ->latest()
            ->paginate(15);
    }

    public function findAssignment(
        int $id
    ): Assignment {
        return Assignment::with([
            'classRoom',
            'trainer',
        ])->findOrFail($id);
    }

    public function findSubmission(
        int $studentId,
        int $submissionId
    ): AssignmentSubmission {
        return AssignmentSubmission::query()
            ->where('id', $submissionId)
            ->where('student_id', $studentId)
            ->with('assignment')
            ->firstOrFail();
    }

    public function findExistingSubmission(
        int $studentId,
        int $assignmentId
    ): ?AssignmentSubmission {
        return AssignmentSubmission::query()
            ->where('student_id', $studentId)
            ->where('assignment_id', $assignmentId)
            ->first();
    }

    public function createSubmission(
        array $data
    ): AssignmentSubmission {
        return AssignmentSubmission::create($data);
    }
}
