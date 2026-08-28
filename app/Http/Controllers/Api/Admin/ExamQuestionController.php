<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExamQuestion\StoreExamQuestionRequest;
use App\Http\Requests\Admin\ExamQuestion\UpdateExamQuestionRequest;
use App\Http\Resources\ExamQuestionResource;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Services\ExamQuestion\ExamQuestionService;
use Illuminate\Http\JsonResponse;

class ExamQuestionController extends Controller
{
    public function __construct(
        protected ExamQuestionService $service
    ) {}

    public function index(Exam $exam)
    {
        return ExamQuestionResource::collection(
            $this->service->getByExam($exam)
        );
    }

    public function store(
        StoreExamQuestionRequest $request,
        Exam $exam
    ) {
        $question = $this->service->create(
            $exam,
            $request->validated()
        );

        return (new ExamQuestionResource($question))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ExamQuestion $question)
    {
        $question->load('options');

        return new ExamQuestionResource($question);
    }

    public function update(
        UpdateExamQuestionRequest $request,
        ExamQuestion $question
    ) {
        $question = $this->service->update(
            $question,
            $request->validated()
        );

        return new ExamQuestionResource($question);
    }

    public function destroy(
        ExamQuestion $question
    ): JsonResponse {
        $this->service->delete($question);

        return response()->json([
            'message' => 'Exam question deleted successfully.',
        ]);
    }
}
