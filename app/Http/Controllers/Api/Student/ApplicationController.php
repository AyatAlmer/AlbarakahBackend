<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\Application\StoreApplicationRequest;
use App\Http\Resources\StudentApplicationQuestionResource;
use App\Http\Resources\StudentApplicationResource;
use App\Models\Application;
use App\Models\Course;
use App\Services\Student\ApplicationService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $service
    ) {}

    public function questions(
        Course $course
    ) {
        $questions = $this->service->getQuestions(
            $course
        );

        return StudentApplicationQuestionResource::collection(
            $questions
        );
    }

    public function store(
        StoreApplicationRequest $request,
        Course $course
    ) {
        $application = $this->service->submit(
            $request->user()->id,
            $course,
            $request->validated()
        );

        return (new StudentApplicationResource($application))
            ->response()
            ->setStatusCode(201);
    }

    public function index(Request $request)
    {
        return StudentApplicationResource::collection(
            $this->service->getMyApplications(
                $request->user()->id
            )
        );
    }

    public function show(
        Request $request,
        Application $application
    ) {
        $application = $this->service->getMyApplication(
            $request->user()->id,
            $application->id
        );

        return new StudentApplicationResource(
            $application
        );
    }
}
