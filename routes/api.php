<?php

use App\Http\Controllers\Api\Admin\AdmissionCandidateController;
use App\Http\Controllers\Api\Admin\AdmissionResultController;
use App\Http\Controllers\Api\Admin\ApplicationController;
use App\Http\Controllers\Api\Admin\ApplicationQuestionController;
use App\Http\Controllers\Api\Admin\ClassRoomController;
use App\Http\Controllers\Api\Admin\CourseController;
use App\Http\Controllers\Api\Admin\EnrollmentController;
use App\Http\Controllers\Api\Admin\ExamController;
use App\Http\Controllers\Api\Admin\ExamQuestionController;
use App\Http\Controllers\Api\Admin\QuestionOptionController;
use App\Http\Controllers\Api\Admin\TrainerController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Trainer\AssignmentController;
use App\Http\Controllers\Api\Trainer\AssignmentSubmissionController;
use App\Http\Controllers\Api\Trainer\ClassRoomController as TrainerClassRoomController;
use App\Http\Controllers\Api\Trainer\LessonController as TrainerLessonController;
use App\Http\Controllers\Api\Trainer\ExamController as TrainerExamController;
use App\Http\Controllers\Api\Trainer\ExamQuestionController as TrainerExamQuestionController;
use App\Http\Controllers\Api\Trainer\QuestionOptionController as TrainerQuestionOptionController;
use App\Http\Controllers\Api\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Api\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Api\Student\AdmissionExamController as StudentAdmissionExamController;
use App\Http\Controllers\Api\Student\MyClassController;
use App\Http\Controllers\Api\Student\LessonController as StudentLessonController;
use App\Http\Controllers\Api\Student\CourseExamController;
use App\Http\Controllers\Api\Student\AssignmentController as StudentAssignmentController;


use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    });
});


Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
//courses
        Route::apiResource('courses', CourseController::class);
//application-questions
Route::get(
            'courses/{course}/application-questions',
            [ApplicationQuestionController::class, 'index']
        );

        Route::post(
            'courses/{course}/application-questions',
            [ApplicationQuestionController::class, 'store']
        );

    Route::apiResource(
    'application-questions',
    ApplicationQuestionController::class
)->only([
    'show',
    'update',
    'destroy',
])->parameters([
    'application-questions' => 'question',
]);

// Admission Exams

Route::get(
    'courses/{course}/admission-exams',
    [ExamController::class, 'index']
);

Route::post(
    'courses/{course}/admission-exams',
    [ExamController::class, 'store']
);

Route::get(
    'exams/{exam}',
    [ExamController::class, 'show']
);

Route::put(
    'exams/{exam}',
    [ExamController::class, 'update']
);

Route::delete(
    'exams/{exam}',
    [ExamController::class, 'destroy']
);

Route::post(
    'exams/{exam}/publish',
    [ExamController::class, 'publish']
);

Route::post(
    'exams/{exam}/close',
    [ExamController::class, 'close']
);

// Exam Questions
Route::get(
    'exams/{exam}/questions',
    [ExamQuestionController::class, 'index']
);

Route::post(
    'exams/{exam}/questions',
    [ExamQuestionController::class, 'store']
);

Route::apiResource(
    'exam-questions',
    ExamQuestionController::class
)->only([
    'show',
    'update',
    'destroy',
])->parameters([
    'exam-questions' => 'question',
]);


// Question Options
Route::get(
    'exam-questions/{question}/options',
    [QuestionOptionController::class, 'index']
);

Route::post(
    'exam-questions/{question}/options',
    [QuestionOptionController::class, 'store']
);

Route::put(
    'question-options/{option}',
    [QuestionOptionController::class, 'update']
);

Route::delete(
    'question-options/{option}',
    [QuestionOptionController::class, 'destroy']
);

//classroom
    Route::apiResource(
        'class-rooms',
        ClassRoomController::class
    );

    // Trainer Assignment

        // Assign trainer to class
        Route::post(
            'classes/{classRoom}/trainer',
            [ClassRoomController::class, 'assignTrainer']
        );

        // Change trainer of class
        Route::put(
            'classes/{classRoom}/trainer',
            [ClassRoomController::class, 'updateTrainer']
        );

        // Remove trainer from class
        Route::delete(
            'classes/{classRoom}/trainer',
            [ClassRoomController::class, 'removeTrainer']
        );

        // Show current trainer of class
        Route::get(
            'classes/{classRoom}/trainer',
            [ClassRoomController::class, 'showTrainer']
        );

Route::apiResource(
    'applications',
    ApplicationController::class
)->only([
    'index',
    'show',
]);

Route::post(
    'applications/{application}/review',
    [ApplicationController::class, 'review']
);

Route::post(
    'applications/{application}/approve',
    [ApplicationController::class, 'approve']
);

Route::post(
    'applications/{application}/reject',
    [ApplicationController::class, 'reject']
);
//trainers
Route::apiResource(
    'trainers',
    TrainerController::class
)->only([
    'index',
    'store',
    'show',
    'update',
    'destroy',
]);

Route::patch(
    'trainers/{trainer}/status',
    [TrainerController::class, 'changeStatus']
);

Route::get(
    'admission-candidates',
    [AdmissionCandidateController::class, 'index']
);
//result

Route::get(
    'admission-results',
    [AdmissionResultController::class, 'index']
);

Route::get(
    'admission-results/{attempt}',
    [AdmissionResultController::class, 'show']
);

Route::get(
    'exams/{exam}/admission-results',
    [AdmissionResultController::class, 'byExam']
);
//application
Route::post(
    'applications/{application}/accept',
    [ApplicationController::class, 'accept']
);
//enrollment

Route::post(
    'classes/{classRoom}/students',
    [EnrollmentController::class, 'assign']
);

Route::get(
    'enrollments',
    [EnrollmentController::class, 'index']
);

Route::get(
    'enrollments/{enrollment}',
    [EnrollmentController::class, 'show']
);

Route::delete(
    'enrollments/{enrollment}',
    [EnrollmentController::class, 'remove']
);

Route::get(
    'classes/{classRoom}/students',
    [EnrollmentController::class, 'classStudents']
);

    });


Route::middleware(['auth:sanctum', 'role:trainer'])
    ->prefix('trainer')
    ->group(function () {

        Route::get(
            'classes',
            [TrainerClassRoomController::class, 'index']
        );

        Route::get(
            'classes/{classRoom}',
            [TrainerClassRoomController::class, 'show']
        );

        Route::get(
            'classes/{classRoom}/students',
            [TrainerClassRoomController::class, 'students']
        );
     Route::get(
            'classes/{classRoom}/lessons',
            [TrainerLessonController::class, 'index']
        );

        Route::post(
            'classes/{classRoom}/lessons',
            [TrainerLessonController::class, 'store']
        );

        Route::get(
            'lessons/{lesson}',
            [TrainerLessonController::class, 'show']
        );

        Route::put(
            'lessons/{lesson}',
            [TrainerLessonController::class, 'update']
        );

        Route::delete(
            'lessons/{lesson}',
            [TrainerLessonController::class, 'destroy']
        );

        Route::post(
            'lessons/{lesson}/publish',
            [TrainerLessonController::class, 'publish']
        );

        Route::get(
    'classes/{classRoom}/assignments',
    [AssignmentController::class, 'index']
);

Route::post(
    'classes/{classRoom}/assignments',
    [AssignmentController::class, 'store']
);

Route::get(
    'assignments/{assignment}',
    [AssignmentController::class, 'show']
);

Route::put(
    'assignments/{assignment}',
    [AssignmentController::class, 'update']
);

Route::delete(
    'assignments/{assignment}',
    [AssignmentController::class, 'destroy']
);

Route::get(
    'assignments/{assignment}/submissions',
    [AssignmentController::class, 'submissions']
);

Route::post(
    'submissions/{submission}/grade',
    [AssignmentSubmissionController::class, 'grade']
);

Route::get(
    'classes/{classRoom}/exams',
    [TrainerExamController::class, 'index']
);

Route::post(
    'classes/{classRoom}/exams',
    [TrainerExamController::class, 'store']
);

Route::get(
    'exams/{exam}',
    [TrainerExamController::class, 'show']
);

Route::put(
    'exams/{exam}',
    [TrainerExamController::class, 'update']
);

Route::delete(
    'exams/{exam}',
    [TrainerExamController::class, 'destroy']
);

Route::post(
    'exams/{exam}/publish',
    [TrainerExamController::class, 'publish']
);

Route::post(
    'exams/{exam}/close',
    [TrainerExamController::class, 'close']
);

Route::get(
    'exams/{exam}/questions',
    [TrainerExamQuestionController::class, 'index']
);

Route::post(
    'exams/{exam}/questions',
    [TrainerExamQuestionController::class, 'store']
);

Route::get(
    'exam-questions/{question}',
    [TrainerExamQuestionController::class, 'show']
);

Route::put(
    'exam-questions/{question}',
    [TrainerExamQuestionController::class, 'update']
);

Route::delete(
    'exam-questions/{question}',
    [TrainerExamQuestionController::class, 'destroy']
);

Route::get(
    'exam-questions/{question}/options',
    [TrainerQuestionOptionController::class, 'index']
);

Route::post(
    'exam-questions/{question}/options',
    [TrainerQuestionOptionController::class, 'store']
);

Route::put(
    'question-options/{option}',
    [TrainerQuestionOptionController::class, 'update']
);

Route::delete(
    'question-options/{option}',
    [TrainerQuestionOptionController::class, 'destroy']
);
    });









Route::middleware(['auth:sanctum', 'role:student'])
    ->prefix('student')
    ->group(function () {

        Route::get(
            'courses',
            [StudentCourseController::class, 'index']
        );

        Route::get(
            'courses/{course}',
            [StudentCourseController::class, 'show']
        );
         // Courses
        Route::get(
            'courses',
            [StudentCourseController::class, 'index']
        );

        Route::get(
            'courses/{course}',
            [StudentCourseController::class, 'show']
        );

        // Application
        Route::get(
            'courses/{course}/application-form',
            [StudentApplicationController::class, 'questions']
        );

        Route::post(
            'courses/{course}/application-form',
            [StudentApplicationController::class, 'store']
        );

        Route::get(
            'applications',
            [StudentApplicationController::class, 'index']
        );

        Route::get(
            'applications/{application}',
            [StudentApplicationController::class, 'show']
        );


Route::get(
    'admission-exams',
    [StudentAdmissionExamController::class, 'index']
);

Route::get(
    'admission-exams/{exam}',
    [StudentAdmissionExamController::class, 'show']
);

Route::post(
    'admission-exams/{exam}/start',
    [StudentAdmissionExamController::class, 'start']
);

Route::get(
    'exam-attempts/{attempt}',
    [StudentAdmissionExamController::class, 'attempt']
);

Route::post(
    'exam-attempts/{attempt}/submit',
    [StudentAdmissionExamController::class, 'submit']
);

Route::get(
    'my-class',
    [MyClassController::class, 'show']
);

Route::get(
    'my-class/lessons',
    function (Request $request) {
        $enrollment = \App\Models\Enrollment::query()
            ->where('student_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();

        return app(StudentLessonController::class)
            ->index(
                $request,
                $enrollment->classRoom
            );
    }
);

Route::get(
    'lessons/{lesson}',
    [StudentLessonController::class, 'show']
);

Route::post(
    'lessons/{lesson}/enter',
    [StudentLessonController::class, 'enter']
);

Route::post(
    'lessons/{lesson}/exit',
    [StudentLessonController::class, 'exit']
);

Route::get(
    'my-class/lessons',
    [StudentLessonController::class, 'myLessons']
);



Route::get(
    'my-class/exams',
    [CourseExamController::class, 'index']
);

Route::get(
    'exams/{exam}',
    [CourseExamController::class, 'show']
);

Route::post(
    'exams/{exam}/start',
    [CourseExamController::class, 'start']
);

Route::get(
    'exam-attempts/{attempt}',
    [CourseExamController::class, 'attempt']
);

Route::post(
    'exam-attempts/{attempt}/submit',
    [CourseExamController::class, 'submit']
);


Route::get(
    'my-class/assignments',
    [StudentAssignmentController::class, 'index']
);

Route::get(
    'assignments/{assignment}',
    [StudentAssignmentController::class, 'show']
);

Route::post(
    'assignments/{assignment}/submit',
    [StudentAssignmentController::class, 'submit']
);

Route::get(
    'submissions/{submission}',
    [StudentAssignmentController::class, 'submission']
);
    });


