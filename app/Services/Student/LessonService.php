<?php

namespace App\Services\Student;

use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Repositories\Student\LessonRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class LessonService
{
    public function __construct(
        protected LessonRepository $repository
    ) {}

    public function getLessons(
        int $studentId,
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        $this->ensureStudentBelongsToClass(
            $studentId,
            $classRoom
        );

        return $this->repository->getPublishedLessons(
            $classRoom
        );
    }

    public function getLesson(
        int $studentId,
        Lesson $lesson
    ): Lesson {
        $this->ensureLessonBelongsToStudentClass(
            $studentId,
            $lesson
        );

        $lesson->student_access =
            $this->repository->findAccess(
                $studentId,
                $lesson->id
            );

        return $lesson;
    }

    public function enter(
        int $studentId,
        Lesson $lesson
    ) {
        $this->ensureLessonBelongsToStudentClass(
            $studentId,
            $lesson
        );

        if (!$lesson->published_at) {
            throw ValidationException::withMessages([
                'lesson' => [
                    'This lesson is not available.'
                ],
            ]);
        }

        $existingAccess =
            $this->repository->findAccess(
                $studentId,
                $lesson->id
            );

        if ($existingAccess) {
            throw ValidationException::withMessages([
                'lesson' => [
                    'You have already accessed this lesson.'
                ],
            ]);
        }

        return $this->repository->createAccess([
            'lesson_id' => $lesson->id,
            'student_id' => $studentId,
            'entered_at' => now(),
            'exited_at' => null,
            'watched_seconds' => 0,
            'completed' => false,
        ]);
    }

    public function exit(
        int $studentId,
        Lesson $lesson,
        ?int $watchedSeconds = null
    ) {
        $this->ensureLessonBelongsToStudentClass(
            $studentId,
            $lesson
        );

        $access = $this->repository->findAccess(
            $studentId,
            $lesson->id
        );

        if (!$access) {
            throw ValidationException::withMessages([
                'lesson' => [
                    'You have not entered this lesson.'
                ],
            ]);
        }

        if ($access->exited_at) {
            throw ValidationException::withMessages([
                'lesson' => [
                    'You have already exited this lesson.'
                ],
            ]);
        }

        $enteredAt = $access->entered_at;

        $elapsedSeconds = $enteredAt
            ? $enteredAt->diffInSeconds(now())
            : 0;

        $watchedSeconds = $watchedSeconds !== null
            ? min(
                max($watchedSeconds, 0),
                $elapsedSeconds
            )
            : $elapsedSeconds;

        $durationSeconds = $lesson->duration_minutes
            ? $lesson->duration_minutes * 60
            : null;

        $completed = $durationSeconds !== null
            && $watchedSeconds >= $durationSeconds;

        return $this->repository->updateAccess(
            $access,
            [
                'exited_at' => now(),
                'watched_seconds' => $watchedSeconds,
                'completed' => $completed,
            ]
        );
    }

    protected function ensureStudentBelongsToClass(
        int $studentId,
        ClassRoom $classRoom
    ): void {
        $exists = \App\Models\Enrollment::query()
            ->where('student_id', $studentId)
            ->where('class_id', $classRoom->id)
            ->where('status', 'active')
            ->exists();

        if (!$exists) {
            abort(404);
        }
    }

   protected function ensureLessonBelongsToStudentClass(
    int $studentId,
    Lesson $lesson
): void {
    $exists = \App\Models\Enrollment::query()
        ->where('student_id', $studentId)
        ->where('class_id', $lesson->class_id)
        ->where('status', 'active')
        ->exists();

    if (!$exists) {
        abort(404);
    }
}
}
