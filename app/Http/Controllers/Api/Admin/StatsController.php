<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function stats(Request $request): JsonResponse
    {
        $request->user()->can('view-admin-panel') || abort(403);

        return response()->json([
            'users'    => [
                'total'     => User::count(),
                'admins'    => User::where('role', 'admin')->count(),
                'testers'   => User::where('role', 'tester')->count(),
                'customers' => User::where('role', 'customer')->count(),
            ],
            'quizzes'  => [
                'total'  => Quiz::count(),
                'active' => Quiz::where('is_active', true)->count(),
            ],
            'attempts' => [
                'total'     => QuizAttempt::where('status', 'completed')->count(),
                'avg_score' => round(QuizAttempt::where('status', 'completed')->avg('score'), 1),
            ],
        ]);
    }
}
