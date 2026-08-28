<?php

namespace App\Services\ClassRoom;

use App\Models\ClassRoom;
use App\Models\User;
use App\Repositories\ClassRoom\ClassRoomRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ClassRoomService
{

    public function __construct(
        protected ClassRoomRepository $repository
    ) {}


    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }


    public function getById(int $id): ClassRoom
    {
        return $this->repository->findById($id);
    }


    public function create(array $data): ClassRoom
    {
        return $this->repository->create($data);
    }


    public function update(
        ClassRoom $classRoom,
        array $data
    ): ClassRoom {

        return $this->repository->update(
            $classRoom,
            $data
        );
    }


    public function delete(
        ClassRoom $classRoom
    ): void {


        if ($classRoom->enrollments()->exists()) {

            throw ValidationException::withMessages([
                'class' => [
                    'Cannot delete a class that has enrolled students.'
                ],
            ]);

        }


        if ($classRoom->lessons()->exists()) {

            throw ValidationException::withMessages([
                'class' => [
                    'Cannot delete a class that has lessons.'
                ],
            ]);

        }


        $this->repository->delete($classRoom);

    }


    public function assignTrainer(
    ClassRoom $classRoom,
    int $trainerId
): ClassRoom {


    $trainer = User::find($trainerId);


    if(!$trainer || !$trainer->isTrainer()){

        throw ValidationException::withMessages([
            'trainer_id'=>[
                'Selected user is not a trainer'
            ]
        ]);

    }


    $classRoom->update([
        'trainer_id'=>$trainerId
    ]);


    return $classRoom->refresh();

}

public function updateTrainer(
    ClassRoom $classRoom,
    int $trainerId
): ClassRoom {

    return $this->assignTrainer(
        $classRoom,
        $trainerId
    );

}

public function removeTrainer(
    ClassRoom $classRoom
): ClassRoom {


    $classRoom->update([
        'trainer_id'=>null
    ]);


    return $classRoom->refresh();

}

}
