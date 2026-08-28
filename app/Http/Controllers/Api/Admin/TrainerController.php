<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Trainer\StoreTrainerRequest;
use App\Http\Requests\Admin\Trainer\UpdateTrainerRequest;
use App\Http\Resources\TrainerResource;
use App\Models\User;
use App\Services\Trainer\TrainerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function __construct(
        protected TrainerService $service
    ) {}

    public function index()
    {
        return TrainerResource::collection(
            $this->service->getAll()
        );
    }

    public function store(StoreTrainerRequest $request)
    {
        $trainer = $this->service->create(
            $request->validated()
        );

        return (new TrainerResource($trainer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $trainer)
    {
        abort_unless(
            $trainer->role === 'trainer',
            404
        );

        return new TrainerResource(
            $trainer->loadCount('classesTrained')
        );
    }

    public function update(
        UpdateTrainerRequest $request,
        User $trainer
    ) {
        $trainer = $this->service->update(
            $trainer,
            $request->validated()
        );

        return new TrainerResource($trainer);
    }

    public function destroy(
        User $trainer
    ): JsonResponse {
        $this->service->delete($trainer);

        return response()->json([
            'message' => 'Trainer deleted successfully.',
        ]);
    }

    public function changeStatus(
        Request $request,
        User $trainer
    ) {
        $request->validate([
            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        $trainer = $this->service->changeStatus(
            $trainer,
            $request->status
        );

        return new TrainerResource($trainer);
    }
}
