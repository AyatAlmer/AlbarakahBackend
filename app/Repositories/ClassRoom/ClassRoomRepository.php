<?php

namespace App\Repositories\ClassRoom;

use App\Models\ClassRoom;
use Illuminate\Database\Eloquent\Collection;

class ClassRoomRepository
{

    public function getAll(): Collection
    {
        return ClassRoom::with([
            'course',
            'trainer'
        ])
        ->latest()
        ->get();
    }


    public function findById(int $id): ClassRoom
    {
        return ClassRoom::with([
            'course',
            'trainer'
        ])
        ->findOrFail($id);
    }


    public function create(array $data): ClassRoom
    {
        return ClassRoom::create($data);
    }


    public function update(
        ClassRoom $classRoom,
        array $data
    ): ClassRoom {

        $classRoom->update($data);

        return $classRoom->refresh();
    }


    public function delete(
        ClassRoom $classRoom
    ): void {

        $classRoom->delete();

    }

}
