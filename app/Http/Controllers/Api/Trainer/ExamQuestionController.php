<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\ExamQuestion\StoreExamQuestionRequest;
use App\Http\Requests\Trainer\ExamQuestion\UpdateExamQuestionRequest;
use App\Http\Resources\ExamQuestionResource;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Services\Trainer\ExamService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamQuestionController extends Controller
{
    public function __construct(
        protected ExamService $examService
    ) {}

    public function index(
        Request $request,
        Exam $exam
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $exam
        );

        return ExamQuestionResource::collection(
            $exam->questions()
                ->with('options')
                ->orderBy('order')
                ->get()
        );
    }

    public function store(
        StoreExamQuestionRequest $request,
        Exam $exam
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $exam
        );

        if ($exam->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft exams can be edited.'
            ], 422);
        }

        $question = $exam->questions()->create(
            $request->validated()
        );

        return (new ExamQuestionResource($question))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        Request $request,
        ExamQuestion $question
    ) {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $question->exam
        );

        $question->load('options');

        return new ExamQuestionResource($question);
    }

    public function update(
        UpdateExamQuestionRequest $request,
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

        $question->update(
            $request->validated()
        );

        return new ExamQuestionResource(
            $question->refresh()
        );
    }

    public function destroy(
        Request $request,
        ExamQuestion $question
    ): JsonResponse {
        $this->examService->ensureTrainerOwnsExam(
            $request->user()->id,
            $question->exam
        );

        if ($question->exam->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft exams can be edited.'
            ], 422);
        }

        $question->delete();

        return response()->json([
            'message' => 'Exam question deleted successfully.',
        ]);
    }
}
