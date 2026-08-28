<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionOption\StoreQuestionOptionRequest;
use App\Http\Requests\Admin\QuestionOption\UpdateQuestionOptionRequest;
use App\Http\Resources\QuestionOptionResource;
use App\Models\ExamQuestion;
use App\Models\QuestionOption;
use App\Services\QuestionOption\QuestionOptionService;
use Illuminate\Http\JsonResponse;

class QuestionOptionController extends Controller
{
    public function __construct(
        protected QuestionOptionService $service
    ) {}

    public function index(ExamQuestion $question)
    {
        return QuestionOptionResource::collection(
            $this->service->getByQuestion($question)
        );
    }

    public function store(
        StoreQuestionOptionRequest $request,
        ExamQuestion $question
    ) {
        $option = $this->service->create(
            $question,
            $request->validated()
        );

        return (new QuestionOptionResource($option))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateQuestionOptionRequest $request,
        QuestionOption $option
    ) {
        $option = $this->service->update(
            $option,
            $request->validated()
        );

        return new QuestionOptionResource($option);
    }

    public function destroy(
        QuestionOption $option
    ): JsonResponse {
        $this->service->delete($option);

        return response()->json([
            'message' => 'Question option deleted successfully.',
        ]);
    }
}
