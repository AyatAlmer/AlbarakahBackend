<?php

namespace App\Services\Student;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Enrollment;
use App\Repositories\Student\CourseExamRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CourseExamService
{
    public function __construct(
        protected CourseExamRepository $repository
    ) {}

    public function getMyClassExams(
        int $studentId
    ): LengthAwarePaginator {
        return $this->repository->getMyClassExams(
            $studentId
        );
    }

    public function getExam(
        int $studentId,
        Exam $exam
    ): Exam {
        $this->ensureStudentBelongsToExam(
            $studentId,
            $exam
        );

        if (
            $exam->type !== 'course'
            || $exam->status !== 'published'
        ) {
            abort(404);
        }

        $this->ensureExamIsAvailable($exam);

        return $this->repository->findExam(
            $exam->id
        );
    }

    public function start(
        int $studentId,
        Exam $exam
    ): ExamAttempt {
        $this->ensureStudentBelongsToExam(
            $studentId,
            $exam
        );

        if ($exam->type !== 'course') {
            abort(404);
        }

        if ($exam->status !== 'published') {
            throw ValidationException::withMessages([
                'exam' => [
                    'This exam is not available.'
                ],
            ]);
        }

        $this->ensureExamIsAvailable($exam);

        $existing = $this->repository
            ->findExistingAttempt(
                $studentId,
                $exam->id
            );

        if ($existing) {
            throw ValidationException::withMessages([
                'exam' => [
                    'You have already attempted this exam.'
                ],
            ]);
        }

        if (!$exam->duration_minutes) {
            throw ValidationException::withMessages([
                'exam' => [
                    'Exam duration is not configured.'
                ],
            ]);
        }

        $totalMarks = $exam->questions()->sum('points');

        if ($totalMarks <= 0) {
            throw ValidationException::withMessages([
                'exam' => [
                    'Exam has no valid questions.'
                ],
            ]);
        }

        $startedAt = now();

        $expiresAt = $startedAt->copy()->addMinutes(
            $exam->duration_minutes
        );

        return DB::transaction(function () use (
            $studentId,
            $exam,
            $startedAt,
            $expiresAt,
            $totalMarks
        ) {
            return $this->repository->createAttempt([
                'exam_id' => $exam->id,
                'student_id' => $studentId,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
                'status' => 'in_progress',
                'total_marks' => $totalMarks,
                'obtained_marks' => 0,
            ]);
        });
    }

    public function getAttempt(
        int $studentId,
        ExamAttempt $attempt
    ): ExamAttempt {
        $attempt = $this->repository->findAttempt(
            $studentId,
            $attempt->id
        );

        if (
            $attempt->status === 'in_progress'
            && $attempt->isExpired()
        ) {
            return $this->expire($attempt);
        }

        return $attempt;
    }

    public function submit(
        int $studentId,
        ExamAttempt $attempt,
        array $submittedAnswers
    ): ExamAttempt {
        $attempt = $this->repository->findAttempt(
            $studentId,
            $attempt->id
        );

        if ($attempt->status !== 'in_progress') {
            throw ValidationException::withMessages([
                'attempt' => [
                    'This exam attempt is no longer active.'
                ],
            ]);
        }

        if ($attempt->isExpired()) {
            return $this->expire($attempt);
        }

        $questions = $attempt->exam
            ->questions()
            ->with('options')
            ->get()
            ->keyBy('id');

        $answers = [];

        foreach ($submittedAnswers as $item) {
            $questionId = $item['question_id'];

            if (!$questions->has($questionId)) {
                throw ValidationException::withMessages([
                    'answers' => [
                        "Question {$questionId} does not belong to this exam."
                    ],
                ]);
            }

            $question = $questions->get($questionId);

            $selectedOption = null;

            if (!empty($item['selected_option_id'])) {
                $selectedOption = $question->options
                    ->firstWhere(
                        'id',
                        $item['selected_option_id']
                    );

                if (!$selectedOption) {
                    throw ValidationException::withMessages([
                        'answers' => [
                            "Selected option does not belong to question {$questionId}."
                        ],
                    ]);
                }
            }

            $isCorrect = false;
            $marks = 0;

            if (
                in_array(
                    $question->type,
                    ['mcq', 'true_false'],
                    true
                )
            ) {
                if (
                    $selectedOption
                    && $selectedOption->is_correct
                ) {
                    $isCorrect = true;
                    $marks = $question->points;
                }
            }

            $answers[] = [
                'question_id' => $question->id,
                'selected_option_id' =>
                    $selectedOption?->id,
                'answer_text' =>
                    $item['answer_text'] ?? null,
                'marks_obtained' => $marks,
                'is_correct' => $isCorrect,
            ];
        }

        return DB::transaction(function () use (
            $attempt,
            $answers
        ) {
            $this->repository->createAnswers(
                $attempt,
                $answers
            );

            $obtainedMarks = collect($answers)
                ->sum('marks_obtained');

            $attempt = $this->repository->updateAttempt(
                $attempt,
                [
                    'status' => 'graded',
                    'submitted_at' => now(),
                    'obtained_marks' => $obtainedMarks,
                ]
            );

            return $attempt->load('exam.course');
        });
    }

    protected function expire(
        ExamAttempt $attempt
    ): ExamAttempt {
        $obtainedMarks = $attempt->answers()
            ->sum('marks_obtained');

        return $this->repository->updateAttempt(
            $attempt,
            [
                'status' => 'expired',
                'submitted_at' => now(),
                'obtained_marks' => $obtainedMarks,
            ]
        );
    }

    protected function ensureStudentBelongsToExam(
        int $studentId,
        Exam $exam
    ): void {
        $enrolled = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('class_id', $exam->class_id)
            ->where('status', 'active')
            ->exists();

        if (!$enrolled) {
            abort(404);
        }
    }

    protected function ensureExamIsAvailable(
        Exam $exam
    ): void {
        $now = now();

        if (
            $exam->starts_at
            && $now->lt($exam->starts_at)
        ) {
            throw ValidationException::withMessages([
                'exam' => [
                    'The exam has not started yet.'
                ],
            ]);
        }

        if (
            $exam->ends_at
            && $now->gt($exam->ends_at)
        ) {
            throw ValidationException::withMessages([
                'exam' => [
                    'The exam has ended.'
                ],
            ]);
        }
    }
}
