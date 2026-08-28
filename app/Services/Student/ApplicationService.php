<?php

namespace App\Services\Student;

use App\Models\Application;
use App\Models\Course;
use App\Repositories\Student\ApplicationRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationService
{
    public function __construct(
        protected ApplicationRepository $repository
    ) {}

    public function getQuestions(
        Course $course
    ) {
        if ($course->status !== 'published') {
            throw ValidationException::withMessages([
                'course' => [
                    'This course is not available for applications.'
                ],
            ]);
        }

        return $this->repository->getQuestionsForCourse($course);
    }

    public function submit(
        int $studentId,
        Course $course,
        array $data
    ): Application {
        if ($course->status !== 'published') {
            throw ValidationException::withMessages([
                'course' => [
                    'This course is not available for applications.'
                ],
            ]);
        }

        $existingApplication =
            $this->repository->findExistingApplication(
                $studentId,
                $course->id
            );

        if ($existingApplication) {
            throw ValidationException::withMessages([
                'course' => [
                    'You have already applied for this course.'
                ],
            ]);
        }

        $questions = $this->repository
            ->getQuestionsForCourse($course)
            ->keyBy('id');

        $submittedAnswers = collect($data['answers']);

        foreach ($submittedAnswers as $item) {
            if (!$questions->has($item['question_id'])) {
                throw ValidationException::withMessages([
                    'answers' => [
                        'One or more questions do not belong to this course.'
                    ],
                ]);
            }
        }

        foreach ($questions as $question) {
            if ($question->is_required) {

                $answer = $submittedAnswers->firstWhere(
                    'question_id',
                    $question->id
                );

                if (
                    !$answer ||
                    !isset($answer['answer']) ||
                    trim((string) $answer['answer']) === ''
                ) {
                    throw ValidationException::withMessages([
                        'answers' => [
                            "Question {$question->id} is required."
                        ],
                    ]);
                }
            }
        }

        return DB::transaction(function () use (
            $studentId,
            $course,
            $submittedAnswers
        ) {
            $application =
                $this->repository->createApplication([
                    'student_id' => $studentId,
                    'course_id' => $course->id,
                    'status' => 'pending',
                ]);

            $form = $this->repository->createForm(
                $application
            );

            $answers = $submittedAnswers
                ->map(function ($item) {
                    return [
                        'question_id' => $item['question_id'],
                        'answer' => $item['answer'] ?? null,
                    ];
                })
                ->values()
                ->all();

            $this->repository->createAnswers(
                $form,
                $answers
            );

            return $application->load([
                'course',
                'form',
            ]);
        });
    }

    public function getMyApplications(
        int $studentId
    ): LengthAwarePaginator {
        return $this->repository->getStudentApplications(
            $studentId
        );
    }

    public function getMyApplication(
        int $studentId,
        int $applicationId
    ): Application {
        return $this->repository->findStudentApplication(
            $studentId,
            $applicationId
        );
    }
}
