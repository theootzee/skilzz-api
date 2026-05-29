<?php

namespace App\Services;

use App\Contracts\AttemptServiceInterface;
use App\Contracts\LoggingServiceInterface;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Pagination\LengthAwarePaginator;

class AttemptService implements AttemptServiceInterface
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function start(Quiz $quiz, User $user): QuizAttempt
    {
        $existing = QuizAttempt::query()
            ->where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            return $existing->load('quiz');
        }

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->logger->log('quiz.started', $user, $quiz, ['attempt_id' => $attempt->id]);

        return $attempt;
    }

    public function submit(QuizAttempt $attempt, array $answerIds): QuizAttempt
    {
        if ($attempt->status === 'completed') {
            throw new HttpResponseException(
                response()->json(['message' => 'Attempt already completed.'], 422)
            );
        }

        $attempt->answers()->delete();

        $quiz = $attempt->quiz()->with('questions.answers')->first();
        $score = 0;
        $maxScore = 0;

        foreach ($quiz->questions as $question) {
            $maxScore += $question->points;

            $selectedIds = collect($answerIds[$question->id] ?? []);
            if ($selectedIds->isEmpty()) {
                continue;
            }

            $correctIds = $question->answers->where('is_correct', true)->pluck('id');

            foreach ($selectedIds as $answerId) {
                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'answer_id' => $answerId,
                ]);
            }

            if (
                $question->type === 'single' &&
                $selectedIds->count() === 1 &&
                $correctIds->contains($selectedIds->first())
            ) {
                $score += $question->points;
            }
            elseif (
                $question->type === 'multiple' &&
                $selectedIds->sort()->values()->toArray() === $correctIds->sort()->values()->toArray()
            ) {
                $score += $question->points;
            }
        }

        $attempt->update([
            'status' => 'completed',
            'score' => $score,
            'max_score' => $maxScore,
            'completed_at' => now(),
        ]);

        $attempt->refresh()->load(['quiz', 'user']);

        $this->logger->log('quiz.submitted', $attempt->user, $quiz, [
            'attempt_id' => $attempt->id,
            'score' => $score,
            'max_score' => $maxScore,
            'passed' => $attempt->passed,
        ]);

        return $attempt;
    }

    public function userHistory(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('quiz:id,title,pass_score')
            ->orderBy('completed_at', 'desc')
            ->paginate($perPage);
    }

    public function quizResults(Quiz $quiz, int $perPage = 15): LengthAwarePaginator
    {
        return QuizAttempt::query()
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->with('user:id,first_name,last_name,email')
            ->orderBy('completed_at', 'desc')
            ->paginate($perPage);
    }

    public function adminResults(int $perPage = 15): LengthAwarePaginator
    {
        return QuizAttempt::query()
            ->where('status', 'completed')
            ->with(['quiz:id,title,pass_score', 'user:id,first_name,last_name,email'])
            ->orderBy('completed_at', 'desc')
            ->paginate($perPage);
    }
}
