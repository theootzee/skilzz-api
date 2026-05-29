<?php

namespace App\Http\Controllers\Api\Result;

use App\Http\Resources\AttemptResource;
use App\Contracts\AttemptServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AllResultsController
{
    public function __construct(private readonly AttemptServiceInterface $attemptService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->user()->can('view-all-results') || abort(403);

        $results = $this->attemptService->adminResults();

        return response()->json(AttemptResource::collection($results)->response()->getData(true));
    }
}
