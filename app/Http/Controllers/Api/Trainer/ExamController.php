<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\Exam\StoreExamRequest;
use App\Http\Requests\Trainer\Exam\UpdateExamRequest;
use App\Http\Resources\TrainerExamResource;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Services\Trainer\ExamService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExamController extends Controller
{
    public function __construct(
        protected ExamService $service
    ) {}

    public function index(
        Request $request,
        ClassRoom $classRoom
    ) {
        return TrainerExamResource::collection(
            $this->service->getByClass(
                $request->user()->id,
                $classRoom
            )
        );
    }

    public function store(
        StoreExamRequest $request,
        ClassRoom $classRoom
    ) {
        $exam = $this->service->create(
            $request->user()->id,
            $classRoom,
            $request->validated()
        );

        return (new TrainerExamResource($exam))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        Request $request,
        Exam $exam
    ) {
        return new TrainerExamResource(
            $this->service->getById(
                $request->user()->id,
                $exam
            )
        );
    }

    public function update(
        UpdateExamRequest $request,
        Exam $exam
    ) {
        $exam = $this->service->update(
            $request->user()->id,
            $exam,
            $request->validated()
        );

        return new TrainerExamResource($exam);
    }

    public function destroy(
        Request $request,
        Exam $exam
    ): JsonResponse {
        $this->service->delete(
            $request->user()->id,
            $exam
        );

        return response()->json([
            'message' => 'Exam deleted successfully.',
        ]);
    }

    public function publish(
        Request $request,
        Exam $exam
    ) {
        $exam = $this->service->publish(
            $request->user()->id,
            $exam
        );

        return new TrainerExamResource($exam);
    }

    public function close(
        Request $request,
        Exam $exam
    ) {
        $exam = $this->service->close(
            $request->user()->id,
            $exam
        );

        return new TrainerExamResource($exam);
    }
}
