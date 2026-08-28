<?php

namespace App\Services\Trainer;

use App\Models\ClassRoom;
use App\Models\Exam;
use App\Repositories\Trainer\ExamRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class ExamService
{
    public function __construct(
        protected ExamRepository $repository
    ) {}

    public function getByClass(
        int $trainerId,
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        $this->ensureTrainerOwnsClass(
            $trainerId,
            $classRoom
        );

        return $this->repository->getByClass($classRoom);
    }

    public function create(
        int $trainerId,
        ClassRoom $classRoom,
        array $data
    ): Exam {
        $this->ensureTrainerOwnsClass(
            $trainerId,
            $classRoom
        );

        $data['course_id'] = $classRoom->course_id;
        $data['class_id'] = $classRoom->id;
        $data['created_by'] = $trainerId;
        $data['type'] = 'course';
        $data['status'] = 'draft';

        return $this->repository->create($data);
    }

    public function getById(
        int $trainerId,
        Exam $exam
    ): Exam {
        $this->ensureTrainerOwnsExam(
            $trainerId,
            $exam
        );

        return $this->repository->findById($exam->id);
    }

    public function update(
        int $trainerId,
        Exam $exam,
        array $data
    ): Exam {
        $this->ensureTrainerOwnsExam(
            $trainerId,
            $exam
        );

        if ($exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => [
                    'Only draft exams can be edited.'
                ],
            ]);
        }

        return $this->repository->update(
            $exam,
            $data
        );
    }

    public function delete(
        int $trainerId,
        Exam $exam
    ): void {
        $this->ensureTrainerOwnsExam(
            $trainerId,
            $exam
        );

        if ($exam->attempts()->exists()) {
            throw ValidationException::withMessages([
                'exam' => [
                    'Cannot delete an exam that has attempts.'
                ],
            ]);
        }

        $this->repository->delete($exam);
    }

    public function publish(
        int $trainerId,
        Exam $exam
    ): Exam {
        $this->ensureTrainerOwnsExam(
            $trainerId,
            $exam
        );

        if ($exam->status !== 'draft') {
            throw ValidationException::withMessages([
                'exam' => [
                    'Only draft exams can be published.'
                ],
            ]);
        }

        if ($exam->questions()->doesntExist()) {
            throw ValidationException::withMessages([
                'exam' => [
                    'Exam must contain at least one question.'
                ],
            ]);
        }

        foreach (
            $exam->questions()->with('options')->get()
            as $question
        ) {
            if (
                in_array(
                    $question->type,
                    ['mcq', 'true_false'],
                    true
                )
                && $question->options->isEmpty()
            ) {
                throw ValidationException::withMessages([
                    'exam' => [
                        "Question {$question->id} must have options."
                    ],
                ]);
            }

            if (
                in_array(
                    $question->type,
                    ['mcq', 'true_false'],
                    true
                )
                && $question->options
                    ->where('is_correct', true)
                    ->count() !== 1
            ) {
                throw ValidationException::withMessages([
                    'exam' => [
                        "Question {$question->id} must have exactly one correct option."
                    ],
                ]);
            }
        }

        $exam->update([
            'status' => 'published',
        ]);

        return $exam->refresh();
    }

   public function close(
    int $trainerId,
    Exam $exam
): Exam {
    $this->ensureTrainerOwnsExam(
        $trainerId,
        $exam
    );

    $exam->update([
        'status' => 'closed',
    ]);

    return $exam->refresh();
}

protected function ensureTrainerOwnsClass(
    int $trainerId,
    ClassRoom $classRoom
): void {
    if ($classRoom->trainer_id !== $trainerId) {
        abort(404);
    }
}

public function ensureTrainerOwnsExam(
    int $trainerId,
    Exam $exam
): void {
    if (
        $exam->created_by !== $trainerId
        || $exam->type !== 'course'
        || !$exam->classRoom
        || $exam->classRoom->trainer_id !== $trainerId
    ) {
        abort(404);
    }
}

}
