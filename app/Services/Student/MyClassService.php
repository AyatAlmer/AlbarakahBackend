<?php

namespace App\Services\Student;

use App\Models\Enrollment;
use App\Repositories\Student\MyClassRepository;
use Illuminate\Validation\ValidationException;

class MyClassService
{
    public function __construct(
        protected MyClassRepository $repository
    ) {}

    public function getMyClass(
        int $studentId
    ): Enrollment {
        $enrollment = $this->repository
            ->getActiveEnrollment($studentId);

        if (!$enrollment) {
            throw ValidationException::withMessages([
                'class' => [
                    'You are not currently enrolled in a class.'
                ],
            ]);
        }

        return $enrollment;
    }
}
