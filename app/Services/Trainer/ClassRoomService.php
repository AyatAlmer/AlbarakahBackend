<?php

namespace App\Services\Trainer;

use App\Models\ClassRoom;
use App\Repositories\Trainer\ClassRoomRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClassRoomService
{
    public function __construct(
        protected ClassRoomRepository $repository
    ) {}

    public function getClasses(
        int $trainerId
    ): LengthAwarePaginator {
        return $this->repository->getTrainerClasses(
            $trainerId
        );
    }

    public function getClass(
        int $trainerId,
        int $classId
    ): ClassRoom {
        return $this->repository->findTrainerClass(
            $trainerId,
            $classId
        );
    }

    public function getStudents(
        int $trainerId,
        int $classId
    ): array {
        $classRoom = $this->repository->findTrainerClass(
            $trainerId,
            $classId
        );

        $students = $this->repository->getClassStudents(
            $classRoom
        );

        return [
            'class' => $classRoom,
            'students' => $students,
        ];
    }
}
