<?php

namespace App\Repositories\Enrollment;

use App\Models\Enrollment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EnrollmentRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Enrollment::query()
            ->with([
                'student',
                'course',
                'classRoom',
            ])
            ->when(
                $filters['student_id'] ?? null,
                fn ($query, $studentId) =>
                    $query->where('student_id', $studentId)
            )
            ->when(
                $filters['class_id'] ?? null,
                fn ($query, $classId) =>
                    $query->where('class_id', $classId)
            )
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) =>
                    $query->where('status', $status)
            )
            ->latest()
            ->paginate(15);
    }

    public function findById(int $id): Enrollment
    {
        return Enrollment::with([
            'student',
            'course',
            'classRoom',
        ])->findOrFail($id);
    }

    public function create(array $data): Enrollment
    {
        return Enrollment::create($data);
    }

    public function update(
        Enrollment $enrollment,
        array $data
    ): Enrollment {
        $enrollment->update($data);

        return $enrollment->refresh();
    }
}
