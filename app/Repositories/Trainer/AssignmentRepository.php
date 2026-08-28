<?php

namespace App\Repositories\Trainer;

use App\Models\Assignment;
use App\Models\ClassRoom;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AssignmentRepository
{
    public function getByClass(
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        return Assignment::query()
            ->where('class_id', $classRoom->id)
            ->latest()
            ->paginate(15);
    }

    public function findById(int $id): Assignment
    {
        return Assignment::with([
            'classRoom',
            'trainer',
        ])->findOrFail($id);
    }

    public function create(array $data): Assignment
    {
        return Assignment::create($data);
    }

    public function update(
        Assignment $assignment,
        array $data
    ): Assignment {
        $assignment->update($data);

        return $assignment->refresh();
    }

    public function delete(Assignment $assignment): void
    {
        $assignment->delete();
    }

    public function getSubmissions(
        Assignment $assignment
    ): LengthAwarePaginator {
        return $assignment->submissions()
            ->with('student')
            ->latest()
            ->paginate(15);
    }
}
