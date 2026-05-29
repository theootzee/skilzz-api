<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Contracts\LoggingServiceInterface;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function login(array $credentials): array
    {
        if (!Auth::attempt($credentials)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->isBlocked()) {
            Auth::logout();
            throw new AuthenticationException('Your account has been blocked.');
        }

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
