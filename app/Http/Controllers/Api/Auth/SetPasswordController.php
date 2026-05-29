<?php

namespace App\Http\Controllers\Api\Auth;

use App\Contracts\LoggingServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SetPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;

class SetPasswordController extends Controller
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function setPassword(SetPasswordRequest $request): JsonResponse
    {
        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => $password])->save();
                $user->tokens()->delete();

                $this->logger->log('user.password_set', $user, $user);
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password set successfully. You can now log in.']);
        }

        return response()->json([
            'message' => match ($status) {
                Password::INVALID_TOKEN => 'This link has expired or is invalid.',
                Password::INVALID_USER => 'No account found with this email.',
                default => 'Could not set password. Please request a new link.',
            },
        ], 422);
    }
}
