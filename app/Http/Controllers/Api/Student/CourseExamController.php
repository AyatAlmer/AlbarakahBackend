<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\Exam\SubmitCourseExamRequest;
use App\Http\Resources\StudentCourseExamResource;
use App\Http\Resources\StudentExamAttemptResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\Student\CourseExamService;
use Illuminate\Http\Request;

class CourseExamController extends Controller
{
    public function __construct(
        protected CourseExamService $service
    ) {}

    public function index(Request $request)
    {
        return StudentCourseExamResource::collection(
            $this->service->getMyClassExams(
                $request->user()->id
            )
        );
    }

    public function show(
        Request $request,
        Exam $exam
    ) {
        $exam = $this->service->getExam(
            $request->user()->id,
            $exam
        );

        return new StudentCourseExamResource($exam);
    }

    public function start(
        Request $request,
        Exam $exam
    ) {
        $attempt = $this->service->start(
            $request->user()->id,
            $exam
        );

        return new StudentExamAttemptResource(
            $attempt
        );
    }

    public function attempt(
        Request $request,
        ExamAttempt $attempt
    ) {
        $attempt = $this->service->getAttempt(
            $request->user()->id,
            $attempt
        );

        return new StudentExamAttemptResource(
            $attempt
        );
    }

    public function submit(
        SubmitCourseExamRequest $request,
        ExamAttempt $attempt
    ) {
        $attempt = $this->service->submit(
            $request->user()->id,
            $attempt,
            $request->validated('answers')
        );

        return new StudentExamAttemptResource(
            $attempt
        );
    }
}
