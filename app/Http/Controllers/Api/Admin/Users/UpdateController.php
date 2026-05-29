<?php

namespace App\Http\Controllers\Api\Admin\Users;

use App\Http\Requests\Admin\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Contracts\UserServiceInterface;
use Illuminate\Http\JsonResponse;

class UpdateController
{
    public function __construct(private readonly UserServiceInterface $userService) {}

    public function __invoke(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updated = $this->userService->update($user, $request->validated());

        return response()->json(new UserResource($updated));
    }
}
