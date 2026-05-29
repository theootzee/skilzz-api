<?php

namespace App\Http\Controllers\Api\Result;

use App\Http\Resources\AttemptResource;
use App\Models\Quiz;
use App\Contracts\AttemptServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizResultsController
{
    public function __construct(private readonly AttemptServiceInterface $attemptService) {}

    public function __invoke(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('viewResults', $quiz) || abort(403);

        $results = $this->attemptService->quizResults($quiz);

        return response()->json(AttemptResource::collection($results)->response()->getData(true));
    }
}
