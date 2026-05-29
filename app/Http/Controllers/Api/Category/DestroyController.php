<?php

namespace App\Http\Controllers\Api\Category;

use App\Models\Category;
use App\Contracts\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DestroyController
{
    public function __construct(private readonly CategoryServiceInterface $categoryService) {}

    public function __invoke(Request $request, Category $category): JsonResponse
    {
        $request->user()->can('manage-users') || abort(403);

        $this->categoryService->delete($category);

        return response()->json(['message' => 'Category deleted.']);
    }
}
