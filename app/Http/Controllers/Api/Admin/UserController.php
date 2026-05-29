<?php

namespace App\Http\Controllers\Api\Admin;

use App\Contracts\UserServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Users\StoreUserRequest;
use App\Http\Requests\Admin\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private readonly UserServiceInterface $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        $users = $this->userService->paginate();

        return response()->json(UserResource::collection($users)->response()->getData(true));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return response()->json(new UserResource($user), 201);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updated = $this->userService->update($user, $request->validated());

        return response()->json(new UserResource($updated));
    }

    public function block(Request $request, User $user): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'Cannot block your own account.'], 422);
        }

        $blocked = $user->blocked_at === null;
        $updated = $this->userService->setBlocked($user, $blocked);

        return response()->json(new UserResource($updated));
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'Cannot delete your own account.'], 422);
        }

        $this->userService->delete($user);

        return response()->json(['message' => 'User deleted.']);
    }
}
