<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Contracts\QuizServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShowController
{
    public function __construct(private readonly QuizServiceInterface $quizService) {}

    public function __invoke(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('view', $quiz) || abort(403);

        $quiz = $this->quizService->findWithQuestions($quiz->id);

        return response()->json(new QuizResource($quiz));
    }
}
