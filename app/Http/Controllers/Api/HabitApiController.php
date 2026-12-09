<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HabitResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HabitApiController extends Controller
{
    /**
     * Get all habits for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $habits = $request->user()
            ->habits()
            ->with('logs')
            ->get();

        return response()->json([
            'habits' => HabitResource::collection($habits),
        ]);
    }

    /**
     * Get a single habit
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $habit = $request->user()
            ->habits()
            ->with('logs')
            ->findOrFail($id);

        return response()->json([
            'habit' => new HabitResource($habit),
        ]);
    }

    /**
     * Get habit statistics
     */
    public function statistics(Request $request, int $id): JsonResponse
    {
        $habit = $request->user()
            ->habits()
            ->findOrFail($id);

        return response()->json([
            'current_streak' => $habit->current_streak,
            'longest_streak' => $habit->longest_streak,
            'total_completions' => $habit->total_completions,
            'completion_rate' => $habit->logs()->count() / 
                max(1, $habit->created_at->diffInDays(now())),
        ]);
    }
}
