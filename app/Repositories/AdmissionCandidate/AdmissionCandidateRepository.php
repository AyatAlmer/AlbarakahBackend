<?php

namespace App\Repositories\AdmissionCandidate;

use App\Models\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdmissionCandidateRepository
{
    public function getAll(?int $courseId = null): LengthAwarePaginator
    {
        return Application::query()
            ->where('status', 'exam_available')
            ->with([
                'student',
                'course',
            ])
            ->when(
                $courseId,
                fn ($query) => $query->where('course_id', $courseId)
            )
            ->latest()
            ->paginate(15);
    }
}
