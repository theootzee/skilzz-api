<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Resources\QuizResource;
use App\Contracts\QuizServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IndexController
{
    public function __construct(private readonly QuizServiceInterface $quizService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $categoryId = $request->integer('category_id') ?: null;

        $quizzes = match (true) {
            $user->isAdmin()  => $this->quizService->paginateAll(),
            $user->isTester() => $this->quizService->paginateForTester($user),
            default           => $this->quizService->paginateActive(12, $categoryId),
        };

        return response()->json(QuizResource::collection($quizzes)->response()->getData(true));
    }
}
