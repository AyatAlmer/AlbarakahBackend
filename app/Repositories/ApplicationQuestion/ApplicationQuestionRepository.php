<?php

namespace App\Repositories\ApplicationQuestion;

use App\Models\ApplicationQuestion;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class ApplicationQuestionRepository
{
    public function getByCourse(Course $course): Collection
    {
        return ApplicationQuestion::query()
            ->forCourse($course->id)
            ->orderBy('order')
            ->get();
    }

    public function findById(int $id): ApplicationQuestion
    {
        return ApplicationQuestion::findOrFail($id);
    }

    public function create(array $data): ApplicationQuestion
    {
        return ApplicationQuestion::create($data);
    }

    public function update(
        ApplicationQuestion $question,
        array $data
    ): ApplicationQuestion {
        $question->update($data);

        return $question->refresh();
    }

    public function delete(ApplicationQuestion $question): void
    {
        $question->delete();
    }
}
