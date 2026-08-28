<?php

namespace App\Repositories\AdmissionResult;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdmissionResultRepository
{
    public function getAll(
        ?int $courseId = null
    ): LengthAwarePaginator {
        return ExamAttempt::query()
            ->whereHas('exam', function ($query) use ($courseId) {
                $query->where('type', 'admission')
                    ->when(
                        $courseId,
                        fn ($q) => $q->where('course_id', $courseId)
                    );
            })
            ->with([
                'student',
                'exam.course',
            ])
            ->latest()
            ->paginate(15);
    }

    public function findById(int $id): ExamAttempt
    {
        return ExamAttempt::query()
            ->whereHas('exam', function ($query) {
                $query->where('type', 'admission');
            })
            ->with([
                'student',
                'exam.course',
                'answers.question',
                'answers.selectedOption',
            ])
            ->findOrFail($id);
    }

    public function getByExam(
        Exam $exam
    ): LengthAwarePaginator {
        return $exam->attempts()
            ->with('student')
            ->latest()
            ->paginate(15);
    }
}
