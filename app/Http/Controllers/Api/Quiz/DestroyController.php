<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Models\Quiz;
use App\Contracts\QuizServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DestroyController
{
    public function __construct(private readonly QuizServiceInterface $quizService) {}

    public function __invoke(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('delete', $quiz) || abort(403);

        $this->quizService->delete($quiz);

        return response()->json(['message' => 'Quiz deleted.']);
    }
}
