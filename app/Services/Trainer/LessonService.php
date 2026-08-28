<?php

namespace App\Services\Trainer;

use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Repositories\Trainer\LessonRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class LessonService
{
    public function __construct(
        protected LessonRepository $repository
    ) {}

    public function getByClass(
        int $trainerId,
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        $this->ensureTrainerOwnsClass(
            $trainerId,
            $classRoom
        );

        return $this->repository->getByClass($classRoom);
    }
public function create(
    int $trainerId,
    ClassRoom $classRoom,
    array $data
): Lesson {
    $this->ensureTrainerOwnsClass(
        $trainerId,
        $classRoom
    );

    $videoPath = null;

    if (isset($data['video'])) {
        $videoPath = $data['video']->store(
            'videos/lessons',
            'public'
        );
    }

    unset($data['video']);

    $data['class_id'] = $classRoom->id;
    $data['trainer_id'] = $trainerId;
    $data['video_path'] = $videoPath;

    return $this->repository->create($data);
}



    public function getById(
        int $trainerId,
        Lesson $lesson
    ): Lesson {
        $this->ensureLessonBelongsToTrainer(
            $trainerId,
            $lesson
        );

        return $this->repository->findById($lesson->id);
    }

   public function update(
    int $trainerId,
    Lesson $lesson,
    array $data
): Lesson {
    $this->ensureLessonBelongsToTrainer(
        $trainerId,
        $lesson
    );

    if ($lesson->published_at !== null) {
        throw ValidationException::withMessages([
            'lesson' => [
                'Published lessons cannot be edited.'
            ],
        ]);
    }

    if (isset($data['video'])) {

        if ($lesson->video_path) {
            Storage::disk('public')->delete(
                $lesson->video_path
            );
        }

        $data['video_path'] = $data['video']->store(
            'videos/lessons',
            'public'
        );

        unset($data['video']);
    }

    return $this->repository->update(
        $lesson,
        $data
    );
}
   public function delete(
    int $trainerId,
    Lesson $lesson
): void {
    $this->ensureLessonBelongsToTrainer(
        $trainerId,
        $lesson
    );

    if ($lesson->published_at !== null) {
        throw ValidationException::withMessages([
            'lesson' => [
                'Published lessons cannot be deleted.'
            ],
        ]);
    }

    if ($lesson->video_path) {
        Storage::disk('public')->delete(
            $lesson->video_path
        );
    }

    $this->repository->delete($lesson);
}
   public function publish(
        int $trainerId,
        Lesson $lesson
    ): Lesson {
        $this->ensureLessonBelongsToTrainer(
            $trainerId,
            $lesson
        );

        $lesson->update([
            'published_at' => now(),
        ]);

        return $lesson->refresh();
    }

    protected function ensureTrainerOwnsClass(
        int $trainerId,
        ClassRoom $classRoom
    ): void {
        if ($classRoom->trainer_id !== $trainerId) {
            abort(404);
        }
    }

    protected function ensureLessonBelongsToTrainer(
        int $trainerId,
        Lesson $lesson
    ): void {
        if ($lesson->trainer_id !== $trainerId) {
            abort(404);
        }
    }
}
