<?php

namespace App\Contracts;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AttemptServiceInterface
{
    public function start(Quiz $quiz, User $user): QuizAttempt;

    public function submit(QuizAttempt $attempt, array $answerIds): QuizAttempt;

    public function userHistory(User $user, int $perPage = 10): LengthAwarePaginator;

    public function quizResults(Quiz $quiz, int $perPage = 15): LengthAwarePaginator;

    public function adminResults(int $perPage = 15): LengthAwarePaginator;
}
