<?php

namespace App\Http\Controllers\Api\Question;

use App\Http\Requests\Question\UpdateQuestionRequest;
use App\Http\Resources\QuestionResource;
use App\Models\Question;
use App\Contracts\QuestionServiceInterface;
use Illuminate\Http\JsonResponse;

class UpdateController
{
    public function __construct(private readonly QuestionServiceInterface $questionService) {}

    public function __invoke(UpdateQuestionRequest $request, Question $question): JsonResponse
    {
        $updated = $this->questionService->update($question, $request->validated());

        return response()->json(new QuestionResource($updated));
    }
}
