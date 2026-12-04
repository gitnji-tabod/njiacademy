<?php

namespace Tests\Feature\Services\Learning;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Entitlement;
use App\Models\Lesson;
use App\Models\LessonQuiz;
use App\Models\Product;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizRetryItem;
use App\Models\User;
use App\Services\Learning\QuizAssessmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QuizAssessmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_scores_answers_queues_missed_questions_and_resolves_them_on_retry(): void
    {
        $assessment = $this->createAssessment();
        $service = app(QuizAssessmentService::class);
        $firstAttempt = $service->startAttempt($assessment['user'], $assessment['quiz']);

        $firstAttempt = $service->submitAttempt($firstAttempt, $assessment['user'], [
            $assessment['questionOne']->id => $assessment['correctOne']->id,
            $assessment['questionTwo']->id => $assessment['wrongTwo']->id,
        ]);

        self::assertSame(66, $firstAttempt->score_percent);
        self::assertFalse($firstAttempt->passed);
        self::assertSame(1, $firstAttempt->correct_answers);
        $retryItem = QuizRetryItem::query()->where('question_id', $assessment['questionTwo']->id)->firstOrFail();
        self::assertSame('queued', $retryItem->status);

        $secondAttempt = $service->startAttempt($assessment['user'], $assessment['quiz']);
        $secondAttempt = $service->submitAttempt($secondAttempt, $assessment['user'], [
            $assessment['questionOne']->id => $assessment['correctOne']->id,
            $assessment['questionTwo']->id => $assessment['correctTwo']->id,
        ]);

        self::assertSame(100, $secondAttempt->score_percent);
        self::assertTrue($secondAttempt->passed);
        self::assertSame('resolved', $retryItem->fresh()->status);
        self::assertSame($secondAttempt->id, $retryItem->fresh()->last_attempt_id);

        try {
            $service->startAttempt($assessment['user'], $assessment['quiz']);
        } catch (ValidationException) {
            self::assertSame(2, $assessment['quiz']->attempts()->count());

            return;
        }

        self::fail('A learner exceeded the quiz attempt limit.');
    }

    public function test_submission_rejects_an_option_from_a_different_question(): void
    {
        $assessment = $this->createAssessment();
        $attempt = app(QuizAssessmentService::class)
            ->startAttempt($assessment['user'], $assessment['quiz']);

        try {
            app(QuizAssessmentService::class)->submitAttempt(
                $attempt,
                $assessment['user'],
                [$assessment['questionOne']->id => $assessment['correctTwo']->id],
            );
        } catch (ValidationException) {
            self::assertSame('in_progress', $attempt->fresh()->status);

            return;
        }

        self::fail('The quiz accepted an answer option from a different question.');
    }

    /**
     * @return array{
     *     user: User,
     *     quiz: LessonQuiz,
     *     questionOne: Question,
     *     questionTwo: Question,
     *     correctOne: QuestionOption,
     *     correctTwo: QuestionOption,
     *     wrongTwo: QuestionOption
     * }
     */
    private function createAssessment(): array
    {
        $user = User::factory()->create();
        $course = Course::create([
            'code' => 'QUIZ-'.fake()->unique()->numerify('####'),
            'slug' => 'quiz-'.fake()->unique()->numerify('####'),
            'name' => 'Assessment Course',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
        $product = Product::create(['key' => 'quiz-access', 'name' => 'Quiz Access']);
        Entitlement::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'course_id' => $course->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);
        $module = CourseModule::create([
            'course_id' => $course->id,
            'code' => 'MODULE-1',
            'title' => 'Foundations',
            'status' => 'active',
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'code' => 'LESSON-1',
            'title' => 'Introduction',
            'status' => 'active',
        ]);
        $quiz = LessonQuiz::create([
            'lesson_id' => $lesson->id,
            'title' => 'Foundations quiz',
            'passing_score_percent' => 75,
            'max_attempts' => 2,
            'status' => 'active',
        ]);
        $questionOne = Question::create([
            'lesson_quiz_id' => $quiz->id,
            'question_type' => 'single_choice',
            'prompt' => 'Question one?',
            'position' => 1,
            'points' => 2,
            'status' => 'active',
        ]);
        $questionTwo = Question::create([
            'lesson_quiz_id' => $quiz->id,
            'question_type' => 'single_choice',
            'prompt' => 'Question two?',
            'position' => 2,
            'points' => 1,
            'status' => 'active',
        ]);
        $correctOne = QuestionOption::create([
            'question_id' => $questionOne->id,
            'body' => 'Correct answer one',
            'is_correct' => true,
            'position' => 1,
        ]);
        $correctTwo = QuestionOption::create([
            'question_id' => $questionTwo->id,
            'body' => 'Correct answer two',
            'is_correct' => true,
            'position' => 1,
        ]);
        $wrongTwo = QuestionOption::create([
            'question_id' => $questionTwo->id,
            'body' => 'Incorrect answer',
            'is_correct' => false,
            'position' => 2,
        ]);

        return compact(
            'user',
            'quiz',
            'questionOne',
            'questionTwo',
            'correctOne',
            'correctTwo',
            'wrongTwo',
        );
    }
}
