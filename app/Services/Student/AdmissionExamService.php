<?php

namespace App\Services\Student;

use App\Models\Application;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Repositories\Student\AdmissionExamRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdmissionExamService
{
    public function __construct(
        protected AdmissionExamRepository $repository
    ) {}

    public function getAvailableExams(
        int $studentId
    ) {
        return $this->repository->getAvailableExams(
            $studentId
        );
    }

    public function getExam(
        int $studentId,
        Exam $exam
    ): Exam {
        if ($exam->type !== 'admission') {
            abort(404);
        }

        $application = $this->repository
            ->findEligibleApplication(
                $studentId,
                $exam->course_id
            );

        if (!$application) {
            abort(404);
        }

        if ($exam->status !== 'published') {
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
        if ($exam->type !== 'admission') {
            abort(404);
        }

        if ($exam->status !== 'published') {
            throw ValidationException::withMessages([
                'exam' => [
                    'This exam is not available.'
                ],
            ]);
        }

        $application = $this->repository
            ->findEligibleApplication(
                $studentId,
                $exam->course_id
            );

        if (!$application) {
            throw ValidationException::withMessages([
                'exam' => [
                    'You are not eligible for this exam.'
                ],
            ]);
        }

        $this->ensureExamIsAvailable($exam);

        $existingAttempt =
            $this->repository->findExistingAttempt(
                $studentId,
                $exam->id
            );

        if ($existingAttempt) {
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

        $startedAt = now();

        $expiresAt = $startedAt->copy()->addMinutes(
            $exam->duration_minutes
        );

        $totalMarks = $exam->questions()->sum('points');

        if ($totalMarks <= 0) {
            throw ValidationException::withMessages([
                'exam' => [
                    'Exam has no valid questions.'
                ],
            ]);
        }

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

    protected function ensureExamIsAvailable(
        Exam $exam
    ): void {
        $now = now();

        if (
            $exam->starts_at !== null
            && $now->lt($exam->starts_at)
        ) {
            throw ValidationException::withMessages([
                'exam' => [
                    'The exam has not started yet.'
                ],
            ]);
        }

        if (
            $exam->ends_at !== null
            && $now->gt($exam->ends_at)
        ) {
            throw ValidationException::withMessages([
                'exam' => [
                    'The exam has ended.'
                ],
            ]);
        }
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

    if (!$attempt->isInProgress()) {
        throw ValidationException::withMessages([
            'attempt' => [
                'This exam attempt is no longer active.'
            ],
        ]);
    }

    if ($attempt->isExpired()) {
        return $this->expireAndGrade(
            $attempt
        );
    }

    $exam = $attempt->exam;

    $questions = $exam->questions()
        ->with('options')
        ->get()
        ->keyBy('id');

    $answersToCreate = [];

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

        $answersToCreate[] = [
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
        $answersToCreate,
        $exam
    ) {
        $this->repository->createAnswers(
            $attempt,
            $answersToCreate
        );

        $obtainedMarks = collect($answersToCreate)
            ->sum('marks_obtained');

        $attempt = $this->repository->updateAttempt(
            $attempt,
            [
                'status' => 'graded',
                'submitted_at' => now(),
                'obtained_marks' => $obtainedMarks,
            ]
        );

        Application::query()
            ->where('student_id', $attempt->student_id)
            ->where('course_id', $exam->course_id)
            ->where('status', 'exam_available')
            ->update([
                'status' => 'exam_completed',
            ]);

        return $attempt;
    });
}
public function expireAndGrade(
    ExamAttempt $attempt
): ExamAttempt {
    if (!$attempt->isInProgress()) {
        return $attempt;
    }

    $answers = $attempt->answers;

    $obtainedMarks = $answers->sum(
        'marks_obtained'
    );

    $attempt = $this->repository->updateAttempt(
        $attempt,
        [
            'status' => 'expired',
            'submitted_at' => now(),
            'obtained_marks' => $obtainedMarks,
        ]
    );

    Application::query()
        ->where('student_id', $attempt->student_id)
        ->where('course_id', $attempt->exam->course_id)
        ->where('status', 'exam_available')
        ->update([
            'status' => 'exam_completed',
        ]);

    return $attempt->refresh();
}

public function getAttempt(
    int $studentId,
    ExamAttempt $attempt
): ExamAttempt {
    $attempt = $this->repository->findAttempt(
        $studentId,
        $attempt->id
    );

    if ($attempt->isInProgress() && $attempt->isExpired()) {
        return $this->expireAndGrade($attempt);
    }

    return $attempt;
}
}
