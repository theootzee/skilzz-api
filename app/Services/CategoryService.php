<?php

namespace App\Services;

use App\Contracts\CategoryServiceInterface;
use App\Contracts\LoggingServiceInterface;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService implements CategoryServiceInterface
{
    private readonly LoggingServiceInterface $logger;

    public function __construct(LoggingServiceInterface $logger)
    {
        $this->logger = $logger;
    }

    public function all(): Collection
    {
        return Category::withCount('quizzes')->orderBy('name')->get();
    }

    public function create(array $data): Category
    {
        $category = Category::create($data);

        $this->logger->log('category.created', auth()->user(), $category, ['name' => $category->name]);

        return $category;
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        $fresh = $category->fresh();

        $this->logger->log('category.updated', auth()->user(), $fresh, ['name' => $fresh->name]);

        return $fresh;
    }

    public function delete(Category $category): void
    {
        $this->logger->log('category.deleted', auth()->user(), null, [
            'category_id' => $category->id,
            'name' => $category->name,
        ]);

        $category->delete();
    }
}
