<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Course\StoreCourseRequest;
use App\Http\Requests\Admin\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Services\Course\CourseService;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    public function __construct(
        protected CourseService $service
    ) {}

    public function index()
    {
        $courses = $this->service->getAll();

        return CourseResource::collection($courses);
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $this->service->create(
            $request->validated()
        );

        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $course = $this->service->update(
            $course,
            $request->validated()
        );

        return new CourseResource($course);
    }

    public function destroy(Course $course): JsonResponse
    {
        $this->service->delete($course);

        return response()->json([
            'message' => 'Course deleted successfully.',
        ]);
    }
}
