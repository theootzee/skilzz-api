<?php

namespace App\Http\Controllers\Api;

use App\Contracts\QuizServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\StoreQuizRequest;
use App\Http\Requests\Quiz\UpdateQuizRequest;
use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private readonly QuizServiceInterface $quizService;

    public function __construct(QuizServiceInterface $quizService)
    {
        $this->quizService = $quizService;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $categoryId = $request->integer('category_id') ?: null;

        $quizzes = match (true) {
            $user->isAdmin() => $this->quizService->paginateAll(),
            $user->isTester() => $this->quizService->paginateForTester($user),
            default => $this->quizService->paginateActive(12, $categoryId),
        };

        return response()->json(QuizResource::collection($quizzes)->response()->getData(true));
    }

    public function show(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('view', $quiz) || abort(403);

        $quiz = $this->quizService->findWithQuestions($quiz->id);

        return response()->json(new QuizResource($quiz));
    }

    public function store(StoreQuizRequest $request): JsonResponse
    {
        $quiz = $this->quizService->create($request->user(), $request->validated());

        return response()->json(new QuizResource($quiz), 201);
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz): JsonResponse
    {
        $updated = $this->quizService->update($quiz, $request->validated());

        return response()->json(new QuizResource($updated));
    }

    public function destroy(Request $request, Quiz $quiz): JsonResponse
    {
        $request->user()->can('delete', $quiz) || abort(403);

        $this->quizService->delete($quiz);

        return response()->json(['message' => 'Quiz deleted.']);
    }
}
