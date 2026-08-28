<?php

namespace App\Services\Exam;

use App\Models\Course;
use App\Models\Exam;
use App\Repositories\Exam\ExamRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ExamService
{
    public function __construct(
        protected ExamRepository $repository
    ) {}

    public function getAdmissionExamsByCourse(Course $course): Collection
    {
        return $this->repository->getAdmissionExamsByCourse($course);
    }

    public function getById(int $id): Exam
    {
        return $this->repository->findById($id);
    }

    public function create(Course $course, array $data): Exam
    {
        $data['course_id'] = $course->id;
        $data['type'] = 'admission';
        $data['status'] = 'draft';

        return $this->repository->create($data);
    }

    public function update(Exam $exam, array $data): Exam
    {
        if ($exam->type !== 'admission') {
            throw ValidationException::withMessages([
                'exam' => ['Only admission exams can be managed here.'],
            ]);
        }

        if ($exam->status === 'published') {
            throw ValidationException::withMessages([
                'exam' => ['Published exam cannot be edited.'],
            ]);
        }

        return $this->repository->update($exam, $data);
    }

    public function delete(Exam $exam): void
    {
        if ($exam->attempts()->exists()) {
            throw ValidationException::withMessages([
                'exam' => ['Cannot delete an exam that has attempts.'],
            ]);
        }

        $this->repository->delete($exam);
    }

    public function publish(Exam $exam): Exam
    {
        if ($exam->type !== 'admission') {
            throw ValidationException::withMessages([
                'exam' => ['This is not an admission exam.'],
            ]);
        }

        if ($exam->questions()->doesntExist()) {
            throw ValidationException::withMessages([
                'exam' => ['Exam must contain at least one question.'],
            ]);
        }

        $exam->update([
            'status' => 'published',
        ]);

        return $exam->refresh();
    }

    public function close(Exam $exam): Exam
    {
        $exam->update([
            'status' => 'closed',
        ]);

        return $exam->refresh();
    }
}
