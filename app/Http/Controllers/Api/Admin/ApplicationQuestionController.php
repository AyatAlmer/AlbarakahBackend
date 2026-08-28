<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApplicationQuestion\StoreApplicationQuestionRequest;
use App\Http\Requests\Admin\ApplicationQuestion\UpdateApplicationQuestionRequest;
use App\Http\Resources\ApplicationQuestionResource;
use App\Models\ApplicationQuestion;
use App\Models\Course;
use App\Services\ApplicationQuestion\ApplicationQuestionService;
use Illuminate\Http\JsonResponse;

class ApplicationQuestionController extends Controller
{
    public function __construct(
        protected ApplicationQuestionService $service
    ) {}

    public function index(Course $course)
    {
        $questions = $this->service->getByCourse($course);

        return ApplicationQuestionResource::collection(
            $questions
        );
    }

    public function store(
        StoreApplicationQuestionRequest $request,
        Course $course
    ) {
        $question = $this->service->create(
            $course,
            $request->validated()
        );

        return (new ApplicationQuestionResource($question))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ApplicationQuestion $question)
    {
        return new ApplicationQuestionResource($question);
    }

    public function update(
        UpdateApplicationQuestionRequest $request,
        ApplicationQuestion $question
    ) {
        $question = $this->service->update(
            $question,
            $request->validated()
        );

        return new ApplicationQuestionResource($question);
    }

    public function destroy(
        ApplicationQuestion $question
    ): JsonResponse {
        $this->service->delete($question);

        return response()->json([
            'message' => 'Application question deleted successfully.',
        ]);
    }
}
