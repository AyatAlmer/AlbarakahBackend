<?php

namespace App\Repositories\Application;

use App\Models\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ApplicationRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Application::query()
            ->with([
                'student',
                'course',
                'form.answers.question',
            ])
            ->when(
                $filters['course_id'] ?? null,
                fn ($query, $courseId) =>
                    $query->where('course_id', $courseId)
            )
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) =>
                    $query->where('status', $status)
            )
            ->latest()
            ->paginate(15);
    }

    public function findById(int $id): Application
    {
        return Application::query()
            ->with([
                'student',
                'course',
                'form.answers.question',
            ])
            ->findOrFail($id);
    }

    public function update(
        Application $application,
        array $data
    ): Application {
        $application->update($data);

        return $application->refresh();
    }
}
