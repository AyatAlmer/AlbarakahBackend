<?php

namespace App\Repositories\Student;

use App\Models\Application;
use App\Models\ApplicationQuestion;
use App\Models\Course;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ApplicationRepository
{
    public function getQuestionsForCourse(
        Course $course
    ): Collection {
        return ApplicationQuestion::query()
            ->active()
            ->forCourse($course->id)
            ->orderBy('order')
            ->get();
    }

    public function findExistingApplication(
        int $studentId,
        int $courseId
    ): ?Application {
        return Application::query()
            ->where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->latest()
            ->first();
    }

    public function createApplication(
        array $data
    ): Application {
        return Application::create($data);
    }

    public function createForm(
        Application $application
    ) {
        return $application->form()->create([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    public function createAnswers(
        $form,
        array $answers
    ): void {
        $form->answers()->createMany($answers);
    }

    public function getStudentApplications(
        int $studentId
    ): LengthAwarePaginator {
        return Application::query()
            ->where('student_id', $studentId)
            ->with([
                'course',
                'form',
            ])
            ->latest()
            ->paginate(15);
    }

    public function findStudentApplication(
        int $studentId,
        int $applicationId
    ): Application {
        return Application::query()
            ->where('student_id', $studentId)
            ->with([
                'course',
                'form.answers.question',
            ])
            ->findOrFail($applicationId);
    }
}
