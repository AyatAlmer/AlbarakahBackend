<?php

namespace App\Services\ExamQuestion;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Repositories\ExamQuestion\ExamQuestionRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ExamQuestionService
{
    public function __construct(
        protected ExamQuestionRepository $repository
    ) {}

    public function getByExam(Exam $exam): Collection
    {
        return $this->repository->getByExam($exam);
    }

    public function create(
        Exam $exam,
        array $data
    ): ExamQuestion {
        if ($exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Questions can only be added to draft exams.'],
            ]);
        }

        $data['exam_id'] = $exam->id;

        return $this->repository->create($data);
    }

    public function update(
        ExamQuestion $question,
        array $data
    ): ExamQuestion {
        if ($question->exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Questions can only be edited in draft exams.'],
            ]);
        }

        return $this->repository->update(
            $question,
            $data
        );
    }

    public function delete(ExamQuestion $question): void
    {
        if ($question->exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Questions can only be deleted from draft exams.'],
            ]);
        }

        $this->repository->delete($question);
    }
}
