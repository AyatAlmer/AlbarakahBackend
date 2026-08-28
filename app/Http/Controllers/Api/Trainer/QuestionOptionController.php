<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\QuestionOption\StoreQuestionOptionRequest;
use App\Http\Requests\Trainer\QuestionOption\UpdateQuestionOptionRequest;
use App\Http\Resources\QuestionOptionResource;
use App\Models\ExamQuestion;
use App\Models\QuestionOption;
use App\Services\Trainer\ExamService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QuestionOptionController extends Controller
{
    public function __construct(
        protected ExamService $examService
    ) {}

    public function index(
        Request $request,
        ExamQuestion $question
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $question->exam
        );

        return QuestionOptionResource::collection(
            $question->options
        );
    }

    public function store(
        StoreQuestionOptionRequest $request,
        ExamQuestion $question
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $question->exam
        );

        if ($question->exam->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft exams can be edited.'
            ], 422);
        }

        if ($question->type === 'short_answer') {
            return response()->json([
                'message' => 'Short answer questions do not have options.'
            ], 422);
        }

        $data = $request->validated();

        if ($data['is_correct'] ?? false) {
            $question->options()
                ->where('is_correct', true)
                ->update([
                    'is_correct' => false
                ]);
        }

        $option = $question->options()->create($data);

        return (new QuestionOptionResource($option))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateQuestionOptionRequest $request,
        QuestionOption $option
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $option->question->exam
        );

        if ($option->question->exam->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft exams can be edited.'
            ], 422);
        }

        $data = $request->validated();

        if ($data['is_correct'] ?? false) {
            $option->question
                ->options()
                ->where('id', '!=', $option->id)
                ->update([
                    'is_correct' => false
                ]);
        }

        $option->update($data);

        return new QuestionOptionResource(
            $option->refresh()
        );
    }

    public function destroy(
        Request $request,
        QuestionOption $option
    ): JsonResponse {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $option->question->exam
        );

        if ($option->question->exam->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft exams can be edited.'
            ], 422);
        }

        $option->delete();

        return response()->json([
            'message' => 'Question option deleted successfully.',
        ]);
    }
}
