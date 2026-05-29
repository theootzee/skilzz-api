<?php

namespace App\Http\Controllers\Api\Admin\Users;

use App\Contracts\UserServiceInterface;
use App\Http\Requests\Admin\Users\StoreUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class StoreController
{
    public function __construct(private readonly UserServiceInterface $userService) {}

    public function __invoke(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return response()->json(new UserResource($user), 201);
    }
}
