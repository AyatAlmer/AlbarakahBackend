<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonAccessResource;
use App\Http\Resources\StudentLessonResource;
use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Services\Student\LessonService;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function __construct(
        protected LessonService $service
    ) {}

    public function index(
        Request $request,
        ClassRoom $classRoom
    ) {
        $lessons = $this->service->getLessons(
            $request->user()->id,
            $classRoom
        );

        return StudentLessonResource::collection(
            $lessons
        );
    }

    public function show(
        Request $request,
        Lesson $lesson
    ) {
        $lesson = $this->service->getLesson(
            $request->user()->id,
            $lesson
        );

        return new StudentLessonResource($lesson);
    }

    public function enter(
        Request $request,
        Lesson $lesson
    ) {
        $access = $this->service->enter(
            $request->user()->id,
            $lesson
        );

        return new LessonAccessResource($access);
    }

    public function exit(
        Request $request,
        Lesson $lesson
    ) {
        $access = $this->service->exit(
            $request->user()->id,
            $lesson,
            $request->integer('watched_seconds')
        );

        return new LessonAccessResource($access);
    }

    public function myLessons(Request $request)
{
    $enrollment = \App\Models\Enrollment::query()
        ->where('student_id', $request->user()->id)
        ->where('status', 'active')
        ->with('classRoom')
        ->first();

    if (!$enrollment) {
        abort(404);
    }

    return $this->index(
        $request,
        $enrollment->classRoom
    );
}
}
