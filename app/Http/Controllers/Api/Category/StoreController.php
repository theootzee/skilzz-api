<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Contracts\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;

class StoreController
{
    public function __construct(private readonly CategoryService $categoryService) {}

    public function __invoke(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return response()->json(new CategoryResource($category), 201);
    }
}
