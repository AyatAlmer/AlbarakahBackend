<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\Lesson\StoreLessonRequest;
use App\Http\Requests\Trainer\Lesson\UpdateLessonRequest;
use App\Http\Resources\TrainerLessonResource;
use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Services\Trainer\LessonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function __construct(
        protected LessonService $service
    ) {}

    public function index(
        Request $request,
        ClassRoom $classRoom
    ) {
        $lessons = $this->service->getByClass(
            $request->user()->id,
            $classRoom
        );

        return TrainerLessonResource::collection($lessons);
    }

    public function store(
        StoreLessonRequest $request,
        ClassRoom $classRoom
    ) {
        $lesson = $this->service->create(
            $request->user()->id,
            $classRoom,
            $request->validated()
        );

        return (new TrainerLessonResource($lesson))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        Request $request,
        Lesson $lesson
    ) {
        $lesson = $this->service->getById(
            $request->user()->id,
            $lesson
        );

        return new TrainerLessonResource($lesson);
    }

    public function update(
        UpdateLessonRequest $request,
        Lesson $lesson
    ) {
        $lesson = $this->service->update(
            $request->user()->id,
            $lesson,
            $request->validated()
        );

        return new TrainerLessonResource($lesson);
    }

    public function destroy(
        Request $request,
        Lesson $lesson
    ): JsonResponse {
        $this->service->delete(
            $request->user()->id,
            $lesson
        );

        return response()->json([
            'message' => 'Lesson deleted successfully.',
        ]);
    }

    public function publish(
        Request $request,
        Lesson $lesson
    ) {
        $lesson = $this->service->publish(
            $request->user()->id,
            $lesson
        );

        return new TrainerLessonResource($lesson);
    }
}
