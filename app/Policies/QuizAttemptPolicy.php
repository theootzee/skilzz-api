<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function view(User $user, QuizAttempt $attempt): bool
    {
        return $user->isAdmin()
            || $attempt->user_id === $user->id
            || $attempt->quiz->created_by === $user->id;
    }

    public function submit(User $user, QuizAttempt $attempt): bool
    {
        return $attempt->user_id === $user->id && $attempt->status === 'in_progress';
    }
}
