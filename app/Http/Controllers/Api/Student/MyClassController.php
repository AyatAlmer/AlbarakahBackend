<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentClassResource;
use App\Services\Student\MyClassService;
use Illuminate\Http\Request;

class MyClassController extends Controller
{
    public function __construct(
        protected MyClassService $service
    ) {}

    public function show(Request $request)
    {
        $enrollment = $this->service->getMyClass(
            $request->user()->id
        );

        return new StudentClassResource($enrollment);
    }
}
