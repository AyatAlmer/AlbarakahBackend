<?php

namespace App\Services\Course;

use App\Models\Course;
use App\Repositories\Course\CourseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class CourseService
{
    public function __construct(
        protected CourseRepository $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): Course
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Course
    {
        return $this->repository->create($data);
    }

    public function update(Course $course, array $data): Course
    {
        return $this->repository->update($course, $data);
    }

    public function delete(Course $course): void
    {


        if ($course->classes()->exists()) {
            throw ValidationException::withMessages([
                'course' => ['Cannot delete a course that has classes.'],
            ]);
        }

        if ($course->applications()->exists()) {
            throw ValidationException::withMessages([
                'course' => ['Cannot delete a course that has applications.'],
            ]);
        }

        $this->repository->delete($course);
    }
}
