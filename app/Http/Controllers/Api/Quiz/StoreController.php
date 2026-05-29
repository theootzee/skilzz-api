<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Requests\Quiz\StoreQuizRequest;
use App\Http\Resources\QuizResource;
use App\Contracts\QuizServiceInterface;
use Illuminate\Http\JsonResponse;

class StoreController
{
    public function __construct(private readonly QuizServiceInterface $quizService) {}

    public function __invoke(StoreQuizRequest $request): JsonResponse
    {
        $quiz = $this->quizService->create($request->user(), $request->validated());

        return response()->json(new QuizResource($quiz), 201);
    }
}
