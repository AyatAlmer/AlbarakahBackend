<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdmissionResultResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\AdmissionResult\AdmissionResultService;
use Illuminate\Http\Request;

class AdmissionResultController extends Controller
{
    public function __construct(
        protected AdmissionResultService $service
    ) {}

    public function index(Request $request)
    {
        $results = $this->service->getAll(
            $request->integer('course_id') ?: null
        );

        return AdmissionResultResource::collection(
            $results
        );
    }

    public function show(ExamAttempt $attempt)
    {
        $attempt = $this->service->getById(
            $attempt->id
        );

        return new AdmissionResultResource($attempt);
    }

    public function byExam(Exam $exam)
    {
        $results = $this->service->getByExam($exam);

        return AdmissionResultResource::collection(
            $results
        );
    }
}
