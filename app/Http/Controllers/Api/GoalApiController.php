<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Goal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoalApiController extends Controller
{
    /**
     * Display a listing of goals
     */
    public function index(Request $request): JsonResponse
    {
        $goals = $request->user()
            ->goals()
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->category, fn($q, $c) => $q->where('category', $c))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->withCount('tasks')
            ->latest()
            ->paginate($request->per_page ?? 15);

        return response()->json($goals);
    }

    /**
     * Store a newly created goal
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:50',
            'deadline' => 'nullable|date',
            'status' => 'in:pending,in_progress,completed,cancelled',
        ]);

        $goal = $request->user()->goals()->create($validated);

        return response()->json($goal, 201);
    }

    /**
     * Display the specified goal
     */
    public function show(Goal $goal): JsonResponse
    {
        $this->authorize('view', $goal);

        return response()->json($goal->load('tasks'));
    }

    /**
     * Update the specified goal
     */
    public function update(Request $request, Goal $goal): JsonResponse
    {
        $this->authorize('update', $goal);

        $validated = $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'category' => 'string|max:50',
            'deadline' => 'nullable|date',
            'status' => 'in:pending,in_progress,completed,cancelled',
        ]);

        $goal->update($validated);

        return response()->json($goal);
    }

    /**
     * Remove the specified goal
     */
    public function destroy(Goal $goal): JsonResponse
    {
        $this->authorize('delete', $goal);

        $goal->delete();

        return response()->json(null, 204);
    }

    /**
     * Get goal statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = $request->user();

        $stats = [
            'total' => $user->goals()->count(),
            'completed' => $user->goals()->where('status', 'completed')->count(),
            'in_progress' => $user->goals()->where('status', 'in_progress')->count(),
            'pending' => $user->goals()->where('status', 'pending')->count(),
            'completion_rate' => 0,
        ];

        if ($stats['total'] > 0) {
            $stats['completion_rate'] = round(($stats['completed'] / $stats['total']) * 100, 2);
        }

        return response()->json($stats);
    }
}
