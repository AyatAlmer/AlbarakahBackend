<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdmissionCandidateResource;
use App\Services\AdmissionCandidate\AdmissionCandidateService;
use Illuminate\Http\Request;

class AdmissionCandidateController extends Controller
{
    public function __construct(
        protected AdmissionCandidateService $service
    ) {}

    public function index(Request $request)
    {
        $candidates = $this->service->getAll(
            $request->integer('course_id') ?: null
        );

        return AdmissionCandidateResource::collection(
            $candidates
        );
    }
}
