<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentCourseResource;
use App\Models\Course;
use App\Services\Student\CourseService;

class CourseController extends Controller
{
    public function __construct(
        protected CourseService $service
    ) {}

    public function index()
    {
        return StudentCourseResource::collection(
            $this->service->getPublishedCourses()
        );
    }

    public function show(Course $course)
    {
        $course = $this->service->getPublishedCourse(
            $course->id
        );

        return new StudentCourseResource($course);
    }
}
