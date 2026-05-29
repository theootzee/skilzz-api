<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Resources\CategoryResource;
use App\Contracts\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IndexController
{
    public function __construct(private readonly CategoryServiceInterface $categoryService) {}

    public function __invoke(Request $request): JsonResponse
    {
        return response()->json(CategoryResource::collection($this->categoryService->all()));
    }
}
