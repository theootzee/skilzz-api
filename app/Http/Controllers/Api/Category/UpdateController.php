<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Contracts\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;

class UpdateController
{
    public function __construct(private readonly CategoryService $categoryService) {}

    public function __invoke(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $updated = $this->categoryService->update($category, $request->validated());

        return response()->json(new CategoryResource($updated));
    }
}
