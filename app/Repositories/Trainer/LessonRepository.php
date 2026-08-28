<?php

namespace App\Repositories\Trainer;

use App\Models\ClassRoom;
use App\Models\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LessonRepository
{
    public function getByClass(ClassRoom $classRoom): LengthAwarePaginator
    {
        return Lesson::query()
            ->where('class_id', $classRoom->id)
            ->latest('order')
            ->paginate(15);
    }

    public function findById(int $id): Lesson
    {
        return Lesson::with('classRoom', 'trainer')
            ->findOrFail($id);
    }

    public function create(array $data): Lesson
    {
        return Lesson::create($data);
    }

    public function update(Lesson $lesson, array $data): Lesson
    {
        $lesson->update($data);

        return $lesson->refresh();
    }

    public function delete(Lesson $lesson): void
    {
        $lesson->delete();
    }
}
