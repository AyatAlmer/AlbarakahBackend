<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Exam\StoreExamRequest;
use App\Http\Requests\Admin\Exam\UpdateExamRequest;
use App\Http\Resources\ExamResource;
use App\Models\Course;
use App\Models\Exam;
use App\Services\Exam\ExamService;
use Illuminate\Http\JsonResponse;

class ExamController extends Controller
{
    public function __construct(
        protected ExamService $service
    ) {}

    public function index(Course $course)
    {
        $exams = $this->service->getAdmissionExamsByCourse($course);

        return ExamResource::collection($exams);
    }

    public function store(
        StoreExamRequest $request,
        Course $course
    ) {
        $data = $request->validated();

        $data['created_by'] = $request->user()->id;

        $exam = $this->service->create(
            $course,
            $data
        );

        return (new ExamResource($exam))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Exam $exam)
    {
        return new ExamResource($exam);
    }

    public function update(
        UpdateExamRequest $request,
        Exam $exam
    ) {
        $exam = $this->service->update(
            $exam,
            $request->validated()
        );

        return new ExamResource($exam);
    }

    public function destroy(Exam $exam): JsonResponse
    {
        $this->service->delete($exam);

        return response()->json([
            'message' => 'Exam deleted successfully.',
        ]);
    }

    public function publish(Exam $exam)
    {
        $exam = $this->service->publish($exam);

        return new ExamResource($exam);
    }

    public function close(Exam $exam)
    {
        $exam = $this->service->close($exam);

        return new ExamResource($exam);
    }
}
