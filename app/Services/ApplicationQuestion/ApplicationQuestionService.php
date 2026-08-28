<?php

namespace App\Services\ApplicationQuestion;

use App\Models\ApplicationQuestion;
use App\Models\Course;
use App\Repositories\ApplicationQuestion\ApplicationQuestionRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ApplicationQuestionService
{
    public function __construct(
        protected ApplicationQuestionRepository $repository
    ) {}

    public function getByCourse(Course $course): Collection
    {
        return $this->repository->getByCourse($course);
    }

    public function getById(int $id): ApplicationQuestion
    {
        return $this->repository->findById($id);
    }

    public function create(
        Course $course,
        array $data
    ): ApplicationQuestion {
        $data['course_id'] = $course->id;

        return $this->repository->create($data);
    }

    public function update(
        ApplicationQuestion $question,
        array $data
    ): ApplicationQuestion {
        return $this->repository->update(
            $question,
            $data
        );
    }

    public function delete(ApplicationQuestion $question): void
    {
        $this->repository->delete($question);
    }
}
