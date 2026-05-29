<?php

namespace App\Http\Controllers\Api\Attempt;

use App\Http\Resources\AttemptResource;
use App\Contracts\AttemptServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController
{
    public function __construct(private readonly AttemptServiceInterface $attemptService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $attempts = $this->attemptService->userHistory($request->user());

        return response()->json(AttemptResource::collection($attempts)->response()->getData(true));
    }
}
