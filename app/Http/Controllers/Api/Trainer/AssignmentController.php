<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\Assignment\StoreAssignmentRequest;
use App\Http\Requests\Trainer\Assignment\UpdateAssignmentRequest;
use App\Http\Resources\TrainerAssignmentResource;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Services\Trainer\AssignmentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AssignmentController extends Controller
{
    public function __construct(
        protected AssignmentService $service
    ) {}

    public function index(
        Request $request,
        ClassRoom $classRoom
    ) {
        $assignments = $this->service->getByClass(
            $request->user()->id,
            $classRoom
        );

        return TrainerAssignmentResource::collection(
            $assignments
        );
    }

    public function store(
        StoreAssignmentRequest $request,
        ClassRoom $classRoom
    ) {
        $assignment = $this->service->create(
            $request->user()->id,
            $classRoom,
            $request->validated()
        );

        return (new TrainerAssignmentResource($assignment))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        Request $request,
        Assignment $assignment
    ) {
        $assignment = $this->service->getById(
            $request->user()->id,
            $assignment
        );

        return new TrainerAssignmentResource($assignment);
    }

    public function update(
        UpdateAssignmentRequest $request,
        Assignment $assignment
    ) {
        $assignment = $this->service->update(
            $request->user()->id,
            $assignment,
            $request->validated()
        );

        return new TrainerAssignmentResource($assignment);
    }

    public function destroy(
        Request $request,
        Assignment $assignment
    ): JsonResponse {
        $this->service->delete(
            $request->user()->id,
            $assignment
        );

        return response()->json([
            'message' => 'Assignment deleted successfully.',
        ]);
    }

    public function submissions(
        Request $request,
        Assignment $assignment
    ) {
        $submissions = $this->service->getSubmissions(
            $request->user()->id,
            $assignment
        );

        return \App\Http\Resources\TrainerAssignmentSubmissionResource::collection(
            $submissions
        );
    }
}
