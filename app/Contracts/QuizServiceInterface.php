<?php

namespace App\Contracts;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface QuizServiceInterface
{
    public function paginateActive(int $perPage = 12, ?int $categoryId = null): LengthAwarePaginator;

    public function paginateForTester(User $tester, int $perPage = 12): LengthAwarePaginator;

    public function paginateAll(int $perPage = 15): LengthAwarePaginator;

    public function findWithQuestions(int $id): Quiz;

    public function create(User $creator, array $data): Quiz;

    public function update(Quiz $quiz, array $data): Quiz;

    public function delete(Quiz $quiz): void;
}
