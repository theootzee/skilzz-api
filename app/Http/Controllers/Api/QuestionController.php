<?php

namespace App\Http\Controllers\Api;

use App\Contracts\QuestionServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Question\StoreQuestionRequest;
use App\Http\Requests\Question\UpdateQuestionRequest;
use App\Http\Resources\QuestionResource;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    private readonly QuestionServiceInterface $questionService;

    public function __construct(QuestionServiceInterface $questionService)
    {
        $this->questionService = $questionService;
    }

    public function store(StoreQuestionRequest $request, Quiz $quiz): JsonResponse
    {
        $question = $this->questionService->create($quiz, $request->validated());

        return response()->json(new QuestionResource($question), 201);
    }

    public function update(UpdateQuestionRequest $request, Question $question): JsonResponse
    {
        $updated = $this->questionService->update($question, $request->validated());

        return response()->json(new QuestionResource($updated));
    }

    public function destroy(Request $request, Question $question): JsonResponse
    {
        $request->user()->can('manageQuestions', $question->quiz) || abort(403);

        $this->questionService->delete($question);

        return response()->json(['message' => 'Question deleted.']);
    }
}
