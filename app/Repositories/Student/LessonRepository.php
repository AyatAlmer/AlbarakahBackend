<?php

namespace App\Repositories\Student;

use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Models\LessonAccess;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LessonRepository
{
    public function getPublishedLessons(
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        return Lesson::query()
            ->where('class_id', $classRoom->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('order')
            ->paginate(15);
    }

    public function findLesson(int $id): Lesson
    {
        return Lesson::with('classRoom')
            ->findOrFail($id);
    }

    public function findAccess(
        int $studentId,
        int $lessonId
    ): ?LessonAccess {
        return LessonAccess::query()
            ->where('student_id', $studentId)
            ->where('lesson_id', $lessonId)
            ->first();
    }

    public function createAccess(
        array $data
    ): LessonAccess {
        return LessonAccess::create($data);
    }

    public function updateAccess(
        LessonAccess $access,
        array $data
    ): LessonAccess {
        $access->update($data);

        return $access->refresh();
    }
}
