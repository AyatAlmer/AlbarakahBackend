<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrainerClassRoomResource;
use App\Http\Resources\TrainerStudentResource;
use App\Models\ClassRoom;
use App\Services\Trainer\ClassRoomService;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function __construct(
        protected ClassRoomService $service
    ) {}

    public function index(Request $request)
    {
        $classes = $this->service->getClasses(
            $request->user()->id
        );

        return TrainerClassRoomResource::collection(
            $classes
        );
    }

    public function show(
        Request $request,
        ClassRoom $classRoom
    ) {
        $classRoom = $this->service->getClass(
            $request->user()->id,
            $classRoom->id
        );

        return new TrainerClassRoomResource(
            $classRoom
        );
    }

    public function students(
        Request $request,
        ClassRoom $classRoom
    ) {
        $result = $this->service->getStudents(
            $request->user()->id,
            $classRoom->id
        );

        return [
            'class' => new TrainerClassRoomResource(
                $result['class']
            ),

            'students' => TrainerStudentResource::collection(
                $result['students']
            ),
        ];
    }
}
