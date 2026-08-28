<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\Exam\SubmitExamRequest;
use App\Http\Resources\StudentExamAttemptResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\Student\AdmissionExamService;
use Illuminate\Http\Request;
use App\Http\Resources\StudentAdmissionExamResource;

class AdmissionExamController extends Controller
{
    public function __construct(
        protected AdmissionExamService $service
    ) {}

    public function index(Request $request)
    {
        return StudentAdmissionExamResource::collection(
            $this->service->getAvailableExams(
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

        return new StudentAdmissionExamResource($exam);
    }

    public function start(
        Request $request,
        Exam $exam
    ) {
        $attempt = $this->service->start(
            $request->user()->id,
            $exam
        );

        return new StudentExamAttemptResource($attempt);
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
        SubmitExamRequest $request,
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
