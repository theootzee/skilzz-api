<?php

namespace App\Http\Controllers\Api\Attempt;

use App\Http\Resources\AttemptResource;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShowController
{
    public function __invoke(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $request->user()->can('view', $attempt) || abort(403);

        return response()->json(new AttemptResource($attempt->load(['quiz', 'user'])));
    }
}
