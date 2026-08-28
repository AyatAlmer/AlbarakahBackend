<?php

namespace App\Repositories\Exam;

use App\Models\Exam;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class ExamRepository
{
    public function getAdmissionExamsByCourse(Course $course): Collection
    {
        return Exam::query()
            ->where('course_id', $course->id)
            ->where('type', 'admission')
            ->latest()
            ->get();
    }

    public function findById(int $id): Exam
    {
        return Exam::findOrFail($id);
    }

    public function create(array $data): Exam
    {
        return Exam::create($data);
    }

    public function update(Exam $exam, array $data): Exam
    {
        $exam->update($data);

        return $exam->refresh();
    }

    public function delete(Exam $exam): void
    {
        $exam->delete();
    }
}
