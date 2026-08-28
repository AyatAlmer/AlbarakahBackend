<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\Assignment\GradeSubmissionRequest;
use App\Http\Resources\TrainerAssignmentSubmissionResource;
use App\Models\AssignmentSubmission;
use App\Services\Trainer\AssignmentSubmissionService;

class AssignmentSubmissionController extends Controller
{
    public function __construct(
        protected AssignmentSubmissionService $service
    ) {}

    public function grade(
        GradeSubmissionRequest $request,
        AssignmentSubmission $submission
    ) {
        $submission = $this->service->grade(
            $request->user()->id,
            $submission,
            $request->validated('grade'),
            $request->validated('feedback')
        );

        return new TrainerAssignmentSubmissionResource(
            $submission
        );
    }
}
