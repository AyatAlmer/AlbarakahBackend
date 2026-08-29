<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\ClassRoom;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\LessonAccess;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\QuestionOption;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ApplicationQuestion;
use App\Models\Application;
use App\Models\ApplicationForm;
use App\Models\ApplicationAnswer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure admin and trainer exist
        $admin = User::where('email', 'admin@example.com')->first();
        if (! $admin) {
            $admin = User::factory()->create([
                'name' => 'System Admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ]);
        }

        $trainer = User::where('email', 'trainer@example.com')->first();
        if (! $trainer) {
            $trainer = User::factory()->create([
                'name' => 'Trainer One',
                'email' => 'trainer@example.com',
                'role' => 'trainer',
            ]);
        }

        // Create students
        $students = User::factory()->count(8)->create([
            'role' => 'student',
        ]);

        // Create courses and related data
        $courses = [];
        for ($i = 1; $i <= 3; $i++) {
            $course = Course::create([
                'name' => "Course $i - Introduction",
                'description' => "Dummy description for Course $i",
                'duration' => 10 * $i,
                'status' => 'published',
            ]);

            // Create one class per course
            $class = ClassRoom::create([
                'course_id' => $course->id,
                'trainer_id' => $trainer->id,
                'name' => "Class $i for {$course->name}",
                'description' => "Classroom for {$course->name}",
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(30),
                'status' => 'ongoing',
            ]);

            // Create lessons for the class
            $lessons = [];
            for ($j = 1; $j <= 5; $j++) {
                $lesson = Lesson::create([
                    'class_id' => $class->id,
                    'trainer_id' => $trainer->id,
                    'title' => "Lesson $j for {$course->name}",
                    'description' => "Content for lesson $j",
                    'video_path' => null,
                    'duration_minutes' => 15 * $j,
                    'order' => $j,
                    'published_at' => Carbon::now()->subDays(10 - $j),
                ]);
                $lessons[] = $lesson;
            }

            // Enroll students
            foreach ($students as $student) {
                Enrollment::create([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'class_id' => $class->id,
                    'status' => 'active',
                    'enrolled_at' => Carbon::now()->subDays(rand(1, 20)),
                ]);
            }

            // Create assignments
            for ($a = 1; $a <= 2; $a++) {
                $assignment = Assignment::create([
                    'class_id' => $class->id,
                    'trainer_id' => $trainer->id,
                    'title' => "Assignment $a for {$course->name}",
                    'description' => "Do the assignment $a",
                    'file_path' => null,
                    'due_at' => Carbon::now()->addDays(7 * $a),
                ]);

                // Create submissions for half of students
                foreach ($students->slice(0, 5) as $student) {
                    AssignmentSubmission::create([
                        'assignment_id' => $assignment->id,
                        'student_id' => $student->id,
                        'file_path' => null,
                        'submitted_at' => Carbon::now()->subDays(rand(0, 5)),
                        'grade' => rand(60, 100),
                        'feedback' => 'Good work',
                        'status' => 'submitted',
                    ]);
                }
            }

            // Create an exam for the course
            $exam = Exam::create([
                'course_id' => $course->id,
                'class_id' => $class->id,
                'created_by' => $admin->id,
                'title' => "Final Exam for {$course->name}",
                'description' => 'This is a dummy exam',
                'type' => 'course',
                'duration_minutes' => 60,
                'pass_score' => 50,
                'starts_at' => Carbon::now()->subDays(5),
                'ends_at' => Carbon::now()->addDays(5),
                'status' => 'published',
            ]);

            // Create questions and options
            $questions = [];
            for ($q = 1; $q <= 6; $q++) {
                $question = ExamQuestion::create([
                    'exam_id' => $exam->id,
                    'question' => "What is the answer to question $q?",
                    'type' => 'mcq',
                    'points' => 1,
                    'order' => $q,
                ]);
                $questions[] = $question;

                // create options (4 options, first is correct)
                for ($opt = 1; $opt <= 4; $opt++) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => "Option $opt for question $q",
                        'is_correct' => $opt === 1,
                    ]);
                }
            }

            // Create exam attempts and answers for some students
            foreach ($students->slice(0, 6) as $student) {
                $attempt = ExamAttempt::create([
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'started_at' => Carbon::now()->subDays(rand(1, 3)),
                    'submitted_at' => Carbon::now()->subDays(rand(0, 1)),
                    'status' => 'submitted',
                ]);

                $total = 0;
                $obtained = 0;
                foreach ($questions as $question) {
                    $total += (float) $question->points;
                    // pick a random option (option_id from question options)
                    $options = $question->options()->get();
                    $selected = $options->random();
                    $isCorrect = (bool) $selected->is_correct;
                    $marks = $isCorrect ? (float) $question->points : 0.0;
                    $obtained += $marks;

                    ExamAnswer::create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                        'selected_option_id' => $selected->id,
                        'answer_text' => null,
                        'marks_obtained' => $marks,
                        'is_correct' => $isCorrect,
                    ]);
                }

                $attempt->update([
                    'total_marks' => $total,
                    'obtained_marks' => $obtained,
                    'status' => 'graded',
                ]);
            }

            // Application questions for the course
            for ($aq = 1; $aq <= 3; $aq++) {
                ApplicationQuestion::create([
                    'course_id' => $course->id,
                    'question' => "Q$aq for application to {$course->name}",
                    'type' => 'text',
                    'options' => null,
                    'is_required' => true,
                    'order' => $aq,
                    'active' => true,
                ]);
            }

            // Create an application from first student
            $applicant = $students->first();
            $application = Application::create([
                'student_id' => $applicant->id,
                'course_id' => $course->id,
                'status' => 'pending',
            ]);

            $form = ApplicationForm::create([
                'application_id' => $application->id,
                'status' => 'submitted',
                'submitted_at' => Carbon::now(),
            ]);

            // Fill answers for the application's questions
            $appQuestions = ApplicationQuestion::where('course_id', $course->id)->get();
            foreach ($appQuestions as $q) {
                ApplicationAnswer::create([
                    'application_form_id' => $form->id,
                    'question_id' => $q->id,
                    'answer' => 'Sample answer for question ' . $q->id,
                ]);
            }

            // Create some lesson accesses (simulate students watching)
            foreach ($students->slice(0, 4) as $student) {
                foreach (array_slice($lessons, 0, 3) as $lesson) {
                    LessonAccess::create([
                        'lesson_id' => $lesson->id,
                        'student_id' => $student->id,
                        'entered_at' => Carbon::now()->subDays(rand(2, 10)),
                        'exited_at' => Carbon::now()->subDays(rand(1, 9)),
                        'watched_seconds' => rand(60, $lesson->duration_minutes * 60),
                        'completed' => rand(0, 1) === 1,
                    ]);
                }
            }

            $courses[] = $course;
        }

        $this->command->info('Dummy data seeded.');
    }
}
