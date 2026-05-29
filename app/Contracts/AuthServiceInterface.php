<?php

namespace App\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    public function login(array $credentials): array;

    public function logout(User $user): void;
}
