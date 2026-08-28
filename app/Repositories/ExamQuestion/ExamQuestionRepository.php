<?php

namespace App\Repositories\ExamQuestion;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Database\Eloquent\Collection;

class ExamQuestionRepository
{
    public function getByExam(Exam $exam): Collection
    {
        return $exam->questions()
            ->with('options')
            ->orderBy('order')
            ->get();
    }

    public function findById(int $id): ExamQuestion
    {
        return ExamQuestion::findOrFail($id);
    }

    public function create(array $data): ExamQuestion
    {
        return ExamQuestion::create($data);
    }

    public function update(
        ExamQuestion $question,
        array $data
    ): ExamQuestion {
        $question->update($data);

        return $question->refresh();
    }

    public function delete(ExamQuestion $question): void
    {
        $question->delete();
    }
}
