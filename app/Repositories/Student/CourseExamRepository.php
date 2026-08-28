<?php

namespace App\Repositories\Student;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Enrollment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseExamRepository
{
    public function getMyClassExams(
        int $studentId
    ): LengthAwarePaginator {
        $enrollment = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->firstOrFail();

        return Exam::query()
            ->where('class_id', $enrollment->class_id)
            ->where('type', 'course')
            ->where('status', 'published')
            ->with('course')
            ->latest()
            ->paginate(15);
    }

    public function findExam(int $id): Exam
    {
        return Exam::query()
            ->with([
                'course',
                'classRoom',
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

    public function createAnswers(
        ExamAttempt $attempt,
        array $answers
    ): void {
        $attempt->answers()->createMany($answers);
    }

    public function updateAttempt(
        ExamAttempt $attempt,
        array $data
    ): ExamAttempt {
        $attempt->update($data);

        return $attempt->refresh();
    }
}
