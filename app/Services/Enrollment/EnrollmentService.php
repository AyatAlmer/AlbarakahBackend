<?php

namespace App\Services\Enrollment;

use App\Models\Application;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\User;
use App\Repositories\Enrollment\EnrollmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function __construct(
        protected EnrollmentRepository $repository
    ) {}

    public function getAll(
        array $filters = []
    ): LengthAwarePaginator {
        return $this->repository->getAll($filters);
    }

    public function getById(int $id): Enrollment
    {
        return $this->repository->findById($id);
    }

    public function assignStudent(
        ClassRoom $classRoom,
        int $studentId
    ): Enrollment {
        $student = User::find($studentId);

        if (!$student || !$student->isStudent()) {
            throw ValidationException::withMessages([
                'student_id' => [
                    'Selected user is not a student.'
                ],
            ]);
        }

        $application = Application::query()
            ->where('student_id', $studentId)
            ->where('course_id', $classRoom->course_id)
            ->where('status', 'accepted')
            ->latest()
            ->first();

        if (!$application) {
            throw ValidationException::withMessages([
                'student_id' => [
                    'Student is not accepted for this course.'
                ],
            ]);
        }

        $alreadyEnrolled = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('course_id', $classRoom->course_id)
            ->where('status', 'active')
            ->exists();

        if ($alreadyEnrolled) {
            throw ValidationException::withMessages([
                'student_id' => [
                    'Student is already enrolled in this course.'
                ],
            ]);
        }

        return $this->repository->create([
            'student_id' => $studentId,
            'course_id' => $classRoom->course_id,
            'class_id' => $classRoom->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);
    }

    public function removeStudent(
        Enrollment $enrollment
    ): Enrollment {
        return $this->repository->update(
            $enrollment,
            [
                'status' => 'dropped',
            ]
        );
    }

    public function getByClass(
    ClassRoom $classRoom
) {
    return Enrollment::query()
        ->where('class_id', $classRoom->id)
        ->where('status', 'active')
        ->with('student')
        ->latest()
        ->paginate(15);
}
}
