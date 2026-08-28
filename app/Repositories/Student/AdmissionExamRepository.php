<?php

namespace App\Repositories\Student;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Database\Eloquent\Collection;

class AdmissionExamRepository
{
    public function getAvailableExams(
        int $studentId
    ): Collection {
        return Exam::query()
            ->where('type', 'admission')
            ->where('status', 'published')
            ->whereHas('course.applications', function ($query) use ($studentId) {
                $query->where('student_id', $studentId)
                    ->where('status', 'exam_available');
            })
            ->with([
                'course',
            ])
            ->latest()
            ->get();
    }

    public function findExam(int $id): Exam
    {
        return Exam::query()
            ->with([
                'course',
                'questions.options',
            ])
            ->findOrFail($id);
    }

    public function findAttempt(
        int $studentId,
        int $attemptId
    ): ExamAttempt {
        return ExamAttempt::query()
            ->where('id', $attemptId)
            ->where('student_id', $studentId)
            ->with([
                'exam.course',
                'answers.question',
                'answers.selectedOption',
            ])
            ->firstOrFail();
    }

    public function findExistingAttempt(
        int $studentId,
        int $examId
    ): ?ExamAttempt {
        return ExamAttempt::query()
            ->where('student_id', $studentId)
            ->where('exam_id', $examId)
            ->first();
    }

    public function createAttempt(
        array $data
    ): ExamAttempt {
        return ExamAttempt::create($data);
    }

    public function updateAttempt(
        ExamAttempt $attempt,
        array $data
    ): ExamAttempt {
        $attempt->update($data);

        return $attempt->refresh();
    }

    public function createAnswers(
        ExamAttempt $attempt,
        array $answers
    ): void {
        $attempt->answers()->createMany($answers);
    }

    public function findEligibleApplication(
    int $studentId,
    int $courseId
) {
    return \App\Models\Application::query()
        ->where('student_id', $studentId)
        ->where('course_id', $courseId)
        ->where('status', 'exam_available')
        ->latest()
        ->first();
}
}
