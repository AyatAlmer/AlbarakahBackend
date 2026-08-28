<?php

namespace App\Repositories\QuestionOption;

use App\Models\ExamQuestion;
use App\Models\QuestionOption;
use Illuminate\Database\Eloquent\Collection;

class QuestionOptionRepository
{
    public function getByQuestion(
        ExamQuestion $question
    ): Collection {
        return $question->options()->get();
    }

    public function create(array $data): QuestionOption
    {
        return QuestionOption::create($data);
    }

    public function update(
        QuestionOption $option,
        array $data
    ): QuestionOption {
        $option->update($data);

        return $option->refresh();
    }

    public function delete(QuestionOption $option): void
    {
        $option->delete();
    }
}
