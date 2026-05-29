<?php

namespace App\Http\Controllers\Api\Question;

use App\Models\Question;
use App\Contracts\QuestionServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DestroyController
{
    public function __construct(private readonly QuestionServiceInterface $questionService) {}

    public function __invoke(Request $request, Question $question): JsonResponse
    {
        $request->user()->can('manageQuestions', $question->quiz) || abort(403);

        $this->questionService->delete($question);

        return response()->json(['message' => 'Question deleted.']);
    }
}
