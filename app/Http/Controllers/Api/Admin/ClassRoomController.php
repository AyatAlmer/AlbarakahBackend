<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClassRoom\AssignTrainerRequest;
use App\Http\Requests\Admin\ClassRoom\StoreClassRoomRequest;
use App\Http\Requests\Admin\ClassRoom\UpdateClassRoomRequest;
use App\Http\Resources\ClassRoomResource;
use App\Models\ClassRoom;
use App\Services\ClassRoom\ClassRoomService;
use Illuminate\Http\JsonResponse;

class ClassRoomController extends Controller
{

    public function __construct(
        protected ClassRoomService $service
    ) {}


    public function index()
    {
        $classes = $this->service->getAll();

        return ClassRoomResource::collection($classes);
    }



    public function store(StoreClassRoomRequest $request)
    {
        $classRoom = $this->service->create(
            $request->validated()
        );


        return (new ClassRoomResource($classRoom))
            ->response()
            ->setStatusCode(201);
    }



    public function show(ClassRoom $classRoom)
    {
        return new ClassRoomResource($classRoom);
    }



    public function update(
        UpdateClassRoomRequest $request,
        ClassRoom $classRoom
    )
    {

        $classRoom = $this->service->update(
            $classRoom,
            $request->validated()
        );


        return new ClassRoomResource($classRoom);
    }




    public function destroy(
        ClassRoom $classRoom
    ): JsonResponse
    {

        $this->service->delete($classRoom);


        return response()->json([
            'message' => 'Class deleted successfully.',
        ]);

    }


    public function assignTrainer(
    AssignTrainerRequest $request,
    ClassRoom $classRoom
)
{

    $classRoom =
        $this->service->assignTrainer(
            $classRoom,
            $request->trainer_id
        );


    return new ClassRoomResource($classRoom);

}
public function updateTrainer(
    AssignTrainerRequest $request,
    ClassRoom $classRoom
)
{

    $classRoom =
        $this->service->updateTrainer(
            $classRoom,
            $request->trainer_id
        );


    return new ClassRoomResource($classRoom);

}

public function removeTrainer(
    ClassRoom $classRoom
)
{

    $classRoom =
        $this->service->removeTrainer(
            $classRoom
        );


    return new ClassRoomResource($classRoom);

}

public function showTrainer(
    ClassRoom $classRoom
)
{

    return response()->json([

        'data'=>[
            'class_id'=>$classRoom->id,

            'trainer'=>$classRoom->trainer
        ]

    ]);

}

}
