<?php

namespace App\Http\Controllers\Api;

use App\Contracts\AttemptServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attempt\SubmitAttemptRequest;
use App\Http\Resources\AttemptResource;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    private readonly AttemptServiceInterface $attemptService;

    public function __construct(AttemptServiceInterface $attemptService)
    {
        $this->attemptService = $attemptService;
    }

    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        abort_unless($quiz->is_active, 403, 'Quiz is not active.');

        $attempt = $this->attemptService->start($quiz, $request->user());

        return response()->json(new AttemptResource($attempt->load('quiz')));
    }

    public function submit(SubmitAttemptRequest $request, QuizAttempt $attempt): JsonResponse
    {
        $completed = $this->attemptService->submit($attempt, $request->validated()['answers']);

        return response()->json(new AttemptResource($completed));
    }

    public function show(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $request->user()->can('view', $attempt) || abort(403);

        return response()->json(new AttemptResource($attempt->load(['quiz', 'user'])));
    }

    public function history(Request $request): JsonResponse
    {
        $attempts = $this->attemptService->userHistory($request->user());

        return response()->json(AttemptResource::collection($attempts)->response()->getData(true));
    }
}
