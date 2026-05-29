<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Quiz $quiz): bool
    {
        return $quiz->is_active || $user->isAdmin() || $quiz->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTester();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || $quiz->created_by === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || $quiz->created_by === $user->id;
    }

    public function manageQuestions(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || $quiz->created_by === $user->id;
    }

    public function viewResults(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || $quiz->created_by === $user->id;
    }
}
