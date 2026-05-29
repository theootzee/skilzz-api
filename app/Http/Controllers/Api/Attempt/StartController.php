<?php

namespace App\Http\Controllers\Api\Attempt;

use App\Http\Resources\AttemptResource;
use App\Models\Quiz;
use App\Contracts\AttemptServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StartController
{
    public function __construct(private readonly AttemptServiceInterface $attemptService) {}

    public function __invoke(Request $request, Quiz $quiz): JsonResponse
    {
        abort_unless($quiz->is_active, 403, 'Quiz is not active.');

        $attempt = $this->attemptService->start($quiz, $request->user());

        return response()->json(new AttemptResource($attempt->load('quiz')));
    }
}
