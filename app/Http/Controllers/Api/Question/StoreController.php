<?php

namespace App\Http\Controllers\Api\Question;

use App\Http\Requests\Question\StoreQuestionRequest;
use App\Http\Resources\QuestionResource;
use App\Models\Quiz;
use App\Contracts\QuestionServiceInterface;
use Illuminate\Http\JsonResponse;

class StoreController
{
    public function __construct(private readonly QuestionServiceInterface $questionService) {}

    public function __invoke(StoreQuestionRequest $request, Quiz $quiz): JsonResponse
    {
        $question = $this->questionService->create($quiz, $request->validated());

        return response()->json(new QuestionResource($question), 201);
    }
}
