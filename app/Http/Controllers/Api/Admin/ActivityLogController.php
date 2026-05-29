<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->user()->can('view-admin-panel') || abort(403);

        $logs = ActivityLog::query()
            ->with('user:id,first_name,last_name,email')
            ->when($request->filled('action'),  fn($q) => $q->where('action', $request->action))
            ->when($request->filled('user_id'), fn($q) => $q->where('user_id', $request->user_id))
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json(
            ActivityLogResource::collection($logs)->response()->getData(true)
        );
    }
}
