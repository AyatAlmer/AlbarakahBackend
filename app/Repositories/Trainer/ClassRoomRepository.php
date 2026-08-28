<?php

namespace App\Repositories\Trainer;

use App\Models\ClassRoom;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClassRoomRepository
{
    public function getTrainerClasses(
        int $trainerId
    ): LengthAwarePaginator {
        return ClassRoom::query()
            ->where('trainer_id', $trainerId)
            ->with('course')
            ->withCount('enrollments')
            ->latest()
            ->paginate(15);
    }

    public function findTrainerClass(
        int $trainerId,
        int $classId
    ): ClassRoom {
        return ClassRoom::query()
            ->where('id', $classId)
            ->where('trainer_id', $trainerId)
            ->with('course')
            ->withCount('enrollments')
            ->firstOrFail();
    }

    public function getClassStudents(
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        return $classRoom->enrollments()
            ->where('status', 'active')
            ->with('student')
            ->latest()
            ->paginate(15);
    }
}
