<?php

namespace App\Services\Learning;

use App\Models\LessonQuiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizRetryItem;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuizAssessmentService
{
    public function __construct(private CourseAccessService $courseAccess) {}

    public function startAttempt(User $user, LessonQuiz $quiz): QuizAttempt
    {
        return DB::transaction(function () use ($user, $quiz): QuizAttempt {
            $quiz = LessonQuiz::query()
                ->with('lesson.courseModule.course')
                ->lockForUpdate()
                ->findOrFail($quiz->getKey());

            if ($quiz->status !== 'active') {
                throw ValidationException::withMessages([
                    'quiz' => 'This quiz is not available for attempts.',
                ]);
            }

            $course = $quiz->lesson?->courseModule?->course;

            if ($course === null || ! $this->courseAccess->canAccess($user, $course)) {
                throw new AuthorizationException('You are not entitled to attempt this quiz.');
            }

            $attemptCount = $quiz->attempts()->where('user_id', $user->id)->count();

            if ($quiz->max_attempts !== null && $attemptCount >= $quiz->max_attempts) {
                throw ValidationException::withMessages([
                    'quiz' => 'The maximum number of attempts has been reached.',
                ]);
            }

            return QuizAttempt::create([
                'lesson_quiz_id' => $quiz->id,
                'user_id' => $user->id,
                'attempt_number' => $attemptCount + 1,
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        });
    }

    /**
     * @param  array<int|string, int|string|null>  $answers  Question IDs mapped to selected option IDs.
     */
    public function submitAttempt(QuizAttempt $attempt, User $user, array $answers): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $user, $answers): QuizAttempt {
            $attempt = QuizAttempt::query()
                ->with('quiz.questions.options')
                ->lockForUpdate()
                ->findOrFail($attempt->getKey());

            if ($attempt->user_id !== $user->id) {
                throw new AuthorizationException('You cannot submit another learner\'s attempt.');
            }

            if ($attempt->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'attempt' => 'This attempt has already been submitted.',
                ]);
            }

            $questions = $attempt->quiz->questions
                ->where('status', 'active')
                ->values();

            if ($questions->isEmpty()) {
                throw ValidationException::withMessages([
                    'attempt' => 'A quiz must contain active questions before it can be submitted.',
                ]);
            }

            $questionIds = $questions->pluck('id')->all();

            foreach ($answers as $questionId => $selectedOptionId) {
                if (! $this->isPositiveInteger($questionId) || ! in_array((int) $questionId, $questionIds, true)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Answers may only be submitted for questions in this quiz.',
                    ]);
                }

                if ($selectedOptionId !== null && ! $this->isPositiveInteger($selectedOptionId)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Each selected answer must be a valid option.',
                    ]);
                }
            }

            $correctAnswers = 0;
            $earnedPoints = 0;
            $totalPoints = (int) $questions->sum('points');

            foreach ($questions as $question) {
                $selectedOptionId = $answers[$question->id] ?? $answers[(string) $question->id] ?? null;
                $selectedOption = $selectedOptionId === null
                    ? null
                    : $question->options->firstWhere('id', (int) $selectedOptionId);

                if ($selectedOptionId !== null && $selectedOption === null) {
                    throw ValidationException::withMessages([
                        'answers' => 'A selected option does not belong to its question.',
                    ]);
                }

                $isCorrect = $selectedOption?->is_correct === true;

                QuizAttemptAnswer::updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'selected_option_id' => $selectedOption?->id,
                        'is_correct' => $selectedOption === null ? null : $isCorrect,
                        'answered_at' => $selectedOption === null ? null : now(),
                    ],
                );

                if ($isCorrect) {
                    $correctAnswers++;
                    $earnedPoints += (int) $question->points;
                    $this->resolveRetryItem($attempt, $question->id);
                } else {
                    $this->queueRetryItem($attempt, $question->id);
                }
            }

            $scorePercent = $totalPoints === 0
                ? 0
                : (int) floor(($earnedPoints / $totalPoints) * 100);

            $attempt->update([
                'score_percent' => $scorePercent,
                'correct_answers' => $correctAnswers,
                'total_questions' => $questions->count(),
                'passed' => $scorePercent >= $attempt->quiz->passing_score_percent,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            return $attempt->fresh(['answers', 'quiz']);
        });
    }

    private function isPositiveInteger(int|string $value): bool
    {
        return (is_int($value) && $value > 0)
            || (is_string($value) && ctype_digit($value) && (int) $value > 0);
    }

    private function queueRetryItem(QuizAttempt $attempt, int $questionId): void
    {
        $retryItem = QuizRetryItem::query()->firstOrNew([
            'user_id' => $attempt->user_id,
            'lesson_quiz_id' => $attempt->lesson_quiz_id,
            'question_id' => $questionId,
        ]);

        if (! $retryItem->exists || $retryItem->status === 'resolved') {
            $retryItem->source_attempt_id = $attempt->id;
        }

        $retryItem->last_attempt_id = $attempt->id;
        $retryItem->status = 'queued';
        $retryItem->resolved_at = null;
        $retryItem->save();
    }

    private function resolveRetryItem(QuizAttempt $attempt, int $questionId): void
    {
        $retryItem = QuizRetryItem::query()
            ->where('user_id', $attempt->user_id)
            ->where('lesson_quiz_id', $attempt->lesson_quiz_id)
            ->where('question_id', $questionId)
            ->where('status', 'queued')
            ->first();

        if ($retryItem !== null) {
            $retryItem->update([
                'last_attempt_id' => $attempt->id,
                'status' => 'resolved',
                'resolved_at' => now(),
            ]);
        }
    }
}
