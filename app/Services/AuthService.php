<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Contracts\LoggingServiceInterface;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    public function __construct(private readonly LoggingServiceInterface $logger) {}

    public function login(array $credentials): array
    {
        if (!Auth::attempt($credentials)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        /** @var User $user */
        $user = Auth::user();
        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        $this->logger->log('user.login', $user);

        return compact('user', 'token');
    }

    public function logout(User $user): void
    {
        $this->logger->log('user.logout', $user);
        $user->currentAccessToken()->delete();
    }
}
