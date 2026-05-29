<?php

namespace App\Http\Controllers\Api;

use App\Contracts\AttemptServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Resources\AttemptResource;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    private readonly AttemptServiceInterface $attemptService;

    public function __construct(AttemptServiceInterface $attemptService)
    {
        $this->attemptService = $attemptService;
    }

    public function quizResults(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('viewResults', $quiz) || abort(403);

        $results = $this->attemptService->quizResults($quiz);

        return response()->json(AttemptResource::collection($results)->response()->getData(true));
    }

    public function adminResults(Request $request): JsonResponse
    {
        $request->user()->can('view-all-results') || abort(403);

        $results = $this->attemptService->adminResults();

        return response()->json(AttemptResource::collection($results)->response()->getData(true));
    }
}
