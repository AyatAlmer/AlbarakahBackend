<?php

namespace App\Repositories\Student;

use App\Models\ClassRoom;
use App\Models\Enrollment;

class MyClassRepository
{
    public function getActiveEnrollment(
        int $studentId
    ): ?Enrollment {
        return Enrollment::query()
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->with([
                'course',
                'classRoom.trainer',
            ])
            ->latest('enrolled_at')
            ->first();
    }
}
