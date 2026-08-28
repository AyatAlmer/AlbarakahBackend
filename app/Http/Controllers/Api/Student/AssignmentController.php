<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\Assignment\SubmitAssignmentRequest;
use App\Http\Resources\StudentAssignmentResource;
use App\Http\Resources\StudentSubmissionResource;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\Student\AssignmentService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function __construct(
        protected AssignmentService $service
    ) {}

    public function index(Request $request)
    {
        return StudentAssignmentResource::collection(
            $this->service->getMyAssignments(
                $request->user()->id
            )
        );
    }

    public function show(
        Request $request,
        Assignment $assignment
    ) {
        $assignment = $this->service->getAssignment(
            $request->user()->id,
            $assignment
        );

        return new StudentAssignmentResource(
            $assignment
        );
    }

    public function submit(
        SubmitAssignmentRequest $request,
        Assignment $assignment
    ) {
        $submission = $this->service->submit(
            $request->user()->id,
            $assignment,
            $request->file('file')
        );

        return (new StudentSubmissionResource($submission))
            ->response()
            ->setStatusCode(201);
    }

    public function submission(
        Request $request,
        AssignmentSubmission $submission
    ) {
        $submission = $this->service->getSubmission(
            $request->user()->id,
            $submission
        );

        return new StudentSubmissionResource(
            $submission
        );
    }
}
