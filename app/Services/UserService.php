<?php

namespace App\Services;

use App\Contracts\LoggingServiceInterface;
use App\Contracts\UserServiceInterface;
use App\Models\User;
use App\Notifications\UserCreatedNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UserService implements UserServiceInterface
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data): User
    {
        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'role' => $data['role'],
            // Random unguessable password — user must set their own via email link
            'password' => Str::random(64),
        ]);

        $token = Password::broker()->createToken($user);
        $frontendUrl = rtrim(config('app.frontend_url', 'http://localhost:5173'), '/');

        $user->notify(new UserCreatedNotification($token, $frontendUrl));

        $this->logger->log('user.created', auth()->user(), $user, [
            'role' => $user->role,
            'email' => $user->email,
        ]);

        return $user;
    }

    public function update(User $user, array $data): User
    {
        $old = $user->only(['first_name', 'last_name', 'email', 'role']);
        $user->update($data);
        $fresh = $user->fresh();

        $this->logger->log('user.updated', auth()->user(), $fresh, [
            'before' => $old,
            'after' => $fresh->only(['first_name', 'last_name', 'email', 'role']),
        ]);

        return $fresh;
    }

    public function setBlocked(User $user, bool $blocked): User
    {
        $user->blocked_at = $blocked ? now() : null;
        $user->save();
        $fresh = $user->fresh();

        if ($blocked) {
            // Revoke active sessions so the block takes effect immediately.
            $fresh->tokens()->delete();
        }

        $this->logger->log($blocked ? 'user.blocked' : 'user.unblocked', auth()->user(), $fresh, [
            'email' => $fresh->email,
        ]);

        return $fresh;
    }

    public function delete(User $user): void
    {
        $this->logger->log('user.deleted', auth()->user(), null, [
            'deleted_user_id' => $user->id,
            'email' => $user->email,
        ]);

        $user->delete();
    }
}
