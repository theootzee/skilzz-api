<?php

namespace App\Http\Controllers\Api\Admin\Users;

use App\Models\User;
use App\Contracts\UserServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DestroyController
{
    public function __construct(private readonly UserServiceInterface $userService) {}

    public function __invoke(Request $request, User $user): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'Cannot delete your own account.'], 422);
        }

        $this->userService->delete($user);

        return response()->json(['message' => 'User deleted.']);
    }
}
