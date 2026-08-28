<?php

namespace App\Repositories\Student;

use App\Models\Course;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseRepository
{
    public function getPublishedCourses(): LengthAwarePaginator
    {
        return Course::query()
            ->where('status', 'published')
            ->latest()
            ->paginate(15);
    }

    public function findPublishedCourse(int $id): Course
    {
        return Course::query()
            ->where('status', 'published')
            ->findOrFail($id);
    }
}
