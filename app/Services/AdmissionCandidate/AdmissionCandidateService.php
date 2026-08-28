<?php

namespace App\Services\AdmissionCandidate;

use App\Repositories\AdmissionCandidate\AdmissionCandidateRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdmissionCandidateService
{
    public function __construct(
        protected AdmissionCandidateRepository $repository
    ) {}

    public function getAll(?int $courseId = null): LengthAwarePaginator
    {
        return $this->repository->getAll($courseId);
    }
}
