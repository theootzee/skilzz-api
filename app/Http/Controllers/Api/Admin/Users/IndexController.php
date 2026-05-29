<?php

namespace App\Http\Controllers\Api\Admin\Users;

use App\Http\Resources\UserResource;
use App\Contracts\UserServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IndexController
{
    public function __construct(private readonly UserServiceInterface $userService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        $users = $this->userService->paginate();

        return response()->json(UserResource::collection($users)->response()->getData(true));
    }
}
