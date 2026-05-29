<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Requests\Quiz\UpdateQuizRequest;
use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Contracts\QuizServiceInterface;
use Illuminate\Http\JsonResponse;

class UpdateController
{
    public function __construct(private readonly QuizServiceInterface $quizService) {}

    public function __invoke(UpdateQuizRequest $request, Quiz $quiz): JsonResponse
    {
        $updated = $this->quizService->update($quiz, $request->validated());

        return response()->json(new QuizResource($updated));
    }
}
