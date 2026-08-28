<?php

namespace App\Services\AdmissionResult;

use App\Models\ExamAttempt;
use App\Repositories\AdmissionResult\AdmissionResultRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class AdmissionResultService
{
    public function __construct(
        protected AdmissionResultRepository $repository
    ) {}

    public function getAll(
        ?int $courseId = null
    ): LengthAwarePaginator {
        return $this->repository->getAll($courseId);
    }

    public function getById(int $id): ExamAttempt
    {
        return $this->repository->findById($id);
    }

    public function getByExam(
        \App\Models\Exam $exam
    ): LengthAwarePaginator {
        if ($exam->type !== 'admission') {
            throw ValidationException::withMessages([
                'exam' => [
                    'This is not an admission exam.'
                ],
            ]);
        }

        return $this->repository->getByExam($exam);
    }

    public function calculatePercentage(
        ExamAttempt $attempt
    ): float {
        if (!$attempt->total_marks || $attempt->total_marks <= 0) {
            return 0;
        }

        return round(
            ($attempt->obtained_marks / $attempt->total_marks) * 100,
            2
        );
    }

    public function isPassed(
        ExamAttempt $attempt
    ): bool {
        $percentage = $this->calculatePercentage($attempt);

        return $percentage >= (float) $attempt->exam->pass_score;
    }
}
