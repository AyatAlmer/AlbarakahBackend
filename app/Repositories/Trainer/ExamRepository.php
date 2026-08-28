<?php

namespace App\Repositories\Trainer;

use App\Models\ClassRoom;
use App\Models\Exam;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ExamRepository
{
    public function getByClass(
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        return Exam::query()
            ->where('class_id', $classRoom->id)
            ->where('type', 'course')
            ->latest()
            ->paginate(15);
    }

    public function findById(int $id): Exam
    {
        return Exam::with([
            'course',
            'classRoom',
        ])->findOrFail($id);
    }

    public function create(array $data): Exam
    {
        return Exam::create($data);
    }

    public function update(
        Exam $exam,
        array $data
    ): Exam {
        $exam->update($data);

        return $exam->refresh();
    }

    public function delete(Exam $exam): void
    {
        $exam->delete();
    }
}
