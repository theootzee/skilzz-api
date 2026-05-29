<?php

namespace App\Services;

use App\Contracts\LoggingServiceInterface;
use App\Contracts\QuizServiceInterface;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class QuizService implements QuizServiceInterface
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function paginateActive(int $perPage = 12, ?int $categoryId = null): LengthAwarePaginator
    {
        return Quiz::query()
            ->where('is_active', true)
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->with(['creator:id,first_name,last_name', 'category:id,name'])
            ->withCount('questions')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function paginateForTester(User $tester, int $perPage = 12): LengthAwarePaginator
    {
        return Quiz::query()
            ->where('created_by', $tester->id)
            ->with('category:id,name')
            ->withCount(['questions', 'attempts'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function paginateAll(int $perPage = 15): LengthAwarePaginator
    {
        return Quiz::query()
            ->with(['creator:id,first_name,last_name', 'category:id,name'])
            ->withCount(['questions', 'attempts'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findWithQuestions(int $id): Quiz
    {
        return Quiz::with(['questions.answers', 'category:id,name', 'creator:id,first_name,last_name'])->findOrFail($id);
    }

    public function create(User $creator, array $data): Quiz
    {
        $quiz = Quiz::create([
            'created_by' => $creator->id,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'time_limit' => $data['time_limit'] ?? null,
            'pass_score' => $data['pass_score'] ?? 1,
        ]);

        $this->logger->log('quiz.created', $creator, $quiz, ['title' => $quiz->title]);

        return $quiz;
    }

    public function update(Quiz $quiz, array $data): Quiz
    {
        $quiz->update($data);
        $fresh = $quiz->fresh();

        $this->logger->log('quiz.updated', auth()->user(), $fresh, ['title' => $fresh->title]);

        return $fresh;
    }

    public function delete(Quiz $quiz): void
    {
        $this->logger->log('quiz.deleted', auth()->user(), null, [
            'quiz_id' => $quiz->id,
            'title' => $quiz->title,
        ]);

        $quiz->delete();
    }
}
