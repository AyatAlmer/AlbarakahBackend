<?php

namespace App\Services\QuestionOption;

use App\Models\ExamQuestion;
use App\Models\QuestionOption;
use App\Repositories\QuestionOption\QuestionOptionRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class QuestionOptionService
{
    public function __construct(
        protected QuestionOptionRepository $repository
    ) {}

    public function getByQuestion(
        ExamQuestion $question
    ): Collection {
        return $this->repository->getByQuestion($question);
    }

    public function create(
        ExamQuestion $question,
        array $data
    ): QuestionOption {
        if ($question->exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Options can only be managed in draft exams.'],
            ]);
        }

        if ($question->type === 'short_answer') {
            throw ValidationException::withMessages([
                'question' => ['Short answer questions do not have options.'],
            ]);
        }

        if ($data['is_correct'] ?? false) {
            $question->options()
                ->where('is_correct', true)
                ->update(['is_correct' => false]);
        }

        $data['question_id'] = $question->id;

        return $this->repository->create($data);
    }

    public function update(
        QuestionOption $option,
        array $data
    ): QuestionOption {
        if ($option->question->exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Options can only be edited in draft exams.'],
            ]);
        }

        if ($data['is_correct'] ?? false) {
            $option->question
                ->options()
                ->where('id', '!=', $option->id)
                ->update(['is_correct' => false]);
        }

        return $this->repository->update(
            $option,
            $data
        );
    }

    public function delete(QuestionOption $option): void
    {
        if ($option->question->exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => ['Options can only be deleted in draft exams.'],
            ]);
        }

        $this->repository->delete($option);
    }
}
