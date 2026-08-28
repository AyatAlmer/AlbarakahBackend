<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Enrollment\AssignStudentRequest;
use App\Http\Resources\EnrollmentResource;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Services\Enrollment\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(
        protected EnrollmentService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'student_id',
            'class_id',
            'status',
        ]);

        return EnrollmentResource::collection(
            $this->service->getAll($filters)
        );
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment = $this->service->getById(
            $enrollment->id
        );

        return new EnrollmentResource($enrollment);
    }

    public function assign(
        AssignStudentRequest $request,
        ClassRoom $classRoom
    ) {
        $enrollment = $this->service->assignStudent(
            $classRoom,
            $request->integer('student_id')
        );

        return (new EnrollmentResource($enrollment))
            ->response()
            ->setStatusCode(201);
    }

    public function remove(
        Enrollment $enrollment
    ) {
        $enrollment = $this->service->removeStudent(
            $enrollment
        );

        return new EnrollmentResource($enrollment);
    }

    public function classStudents(ClassRoom $classRoom)
{
    return EnrollmentResource::collection(
        $this->service->getByClass($classRoom)
    );
}
}
