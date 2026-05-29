<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function view(User $user, Quiz $quiz): bool
    {
        // Customer vidi samo aktivne kvizove, tester vidi svoje
        return $quiz->is_active
            || $quiz->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isTester();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $quiz->created_by === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $quiz->created_by === $user->id;
    }

    public function manageQuestions(User $user, Quiz $quiz): bool
    {
        return $quiz->created_by === $user->id;
    }

    public function viewResults(User $user, Quiz $quiz): bool
    {
        return $quiz->created_by === $user->id;
    }
}
