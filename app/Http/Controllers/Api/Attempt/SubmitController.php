<?php

namespace App\Http\Controllers\Api\Attempt;

use App\Http\Requests\Attempt\SubmitAttemptRequest;
use App\Http\Resources\AttemptResource;
use App\Models\QuizAttempt;
use App\Contracts\AttemptServiceInterface;
use Illuminate\Http\JsonResponse;

class SubmitController
{
    public function __construct(private readonly AttemptServiceInterface $attemptService) {}

    public function __invoke(SubmitAttemptRequest $request, QuizAttempt $attempt): JsonResponse
    {
        $completed = $this->attemptService->submit($attempt, $request->validated()['answers']);

        return response()->json(new AttemptResource($completed));
    }
}
