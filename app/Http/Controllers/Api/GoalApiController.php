<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GoalResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoalApiController extends Controller
{
    /**
     * Get all goals for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');

        $query = $request->user()->goals()->with('tasks');

        if ($status) {
            $query->where('status', $status);
        }

        $goals = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'goals' => GoalResource::collection($goals),
        ]);
    }

    /**
     * Get a single goal
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $goal = $request->user()
            ->goals()
            ->with('tasks')
            ->findOrFail($id);

        return response()->json([
            'goal' => new GoalResource($goal),
        ]);
    }
}
