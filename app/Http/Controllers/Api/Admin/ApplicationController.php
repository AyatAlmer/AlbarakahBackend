<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Application\RejectApplicationRequest;
use App\Http\Requests\Admin\Application\ReviewApplicationRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Services\Application\ApplicationService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'course_id',
            'status',
        ]);

        $applications = $this->service->getAll($filters);

        return ApplicationResource::collection(
            $applications
        );
    }

    public function show(Application $application)
    {
        $application = $this->service->getById(
            $application->id
        );

        return new ApplicationResource($application);
    }

    public function review(
        ReviewApplicationRequest $request,
        Application $application
    ) {
        $application = $this->service->startReview(
            $application
        );

        return new ApplicationResource($application);
    }

    public function approve(
        Application $application
    ) {
        $application = $this->service->approve(
            $application
        );

        return new ApplicationResource($application);
    }

    public function reject(
        RejectApplicationRequest $request,
        Application $application
    ) {
        $application = $this->service->reject(
            $application,
            $request->validated('admin_notes')
        );

        return new ApplicationResource($application);
    }

    public function accept(Application $application)
{
    $application = $this->service->accept(
        $application
    );

    return new ApplicationResource($application);
}
}
