<?php

namespace App\Services\Application;

use App\Models\Application;
use App\Models\ExamAttempt;
use App\Repositories\Application\ApplicationRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class ApplicationService
{
    public function __construct(
        protected ApplicationRepository $repository
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->getAll($filters);
    }

    public function getById(int $id): Application
    {
        return $this->repository->findById($id);
    }

    public function startReview(
        Application $application
    ): Application {
        if ($application->status !== 'pending') {
            throw ValidationException::withMessages([
                'application' => [
                    'Only pending applications can be reviewed.'
                ],
            ]);
        }

        return $this->repository->update(
            $application,
            [
                'status' => 'under_review',
                'reviewed_by' => auth()->id(),
            ]
        );
    }

    public function approve(
        Application $application
    ): Application {
        if (!in_array(
            $application->status,
            ['pending', 'under_review'],
            true
        )) {
            throw ValidationException::withMessages([
                'application' => [
                    'This application cannot be approved.'
                ],
            ]);
        }

        return $this->repository->update(
            $application,
            [
                'status' => 'exam_available',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]
        );
    }

    public function reject(
        Application $application,
        string $notes
    ): Application {
        if (!in_array(
            $application->status,
            ['pending', 'under_review'],
            true
        )) {
            throw ValidationException::withMessages([
                'application' => [
                    'This application cannot be rejected.'
                ],
            ]);
        }

        return $this->repository->update(
            $application,
            [
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'admin_notes' => $notes,
            ]
        );
    }

    public function accept(
    Application $application
): Application {
    if ($application->status !== 'exam_completed') {
        throw ValidationException::withMessages([
            'application' => [
                'Student must complete the admission exam first.'
            ],
        ]);
    }

    $attempt = ExamAttempt::query()
        ->where('student_id', $application->student_id)
        ->where('status', 'graded')
        ->whereHas('exam', function ($query) use ($application) {
            $query->where('course_id', $application->course_id)
                  ->where('type', 'admission');
        })
        ->latest()
        ->first();

    if (!$attempt) {
        throw ValidationException::withMessages([
            'application' => [
                'No graded admission exam attempt was found.'
            ],
        ]);
    }

    if (!$attempt->total_marks || $attempt->total_marks <= 0) {
        throw ValidationException::withMessages([
            'application' => [
                'The exam result is invalid.'
            ],
        ]);
    }

    $percentage = (
        $attempt->obtained_marks / $attempt->total_marks
    ) * 100;

    if ($percentage < $attempt->exam->pass_score) {
        throw ValidationException::withMessages([
            'application' => [
                'Student did not pass the admission exam.'
            ],
        ]);
    }

    return $this->repository->update(
        $application,
        [
            'status' => 'accepted',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]
    );
}
}
