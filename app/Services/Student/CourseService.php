<?php

namespace App\Services\Student;

use App\Models\Course;
use App\Repositories\Student\CourseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseService
{
    public function __construct(
        protected CourseRepository $repository
    ) {}

    public function getPublishedCourses(): LengthAwarePaginator
    {
        return $this->repository->getPublishedCourses();
    }

    public function getPublishedCourse(int $id): Course
    {
        return $this->repository->findPublishedCourse($id);
    }
}
