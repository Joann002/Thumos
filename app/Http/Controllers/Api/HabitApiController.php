<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HabitApiController extends Controller
{
    /**
     * Display a listing of habits
     */
    public function index(Request $request): JsonResponse
    {
        $habits = $request->user()
            ->habits()
            ->when($request->frequency, fn($q, $f) => $q->where('frequency', $f))
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return response()->json($habits);
    }

    /**
     * Store a newly created habit
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|in:daily,weekly,monthly',
            'target_days' => 'nullable|array',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);

        $habit = $request->user()->habits()->create($validated);

        return response()->json($habit, 201);
    }

    /**
     * Display the specified habit
     */
    public function show(Habit $habit): JsonResponse
    {
        $this->authorize('view', $habit);

        return response()->json($habit->load('logs'));
    }

    /**
     * Update the specified habit
     */
    public function update(Request $request, Habit $habit): JsonResponse
    {
        $this->authorize('update', $habit);

        $validated = $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'in:daily,weekly,monthly',
            'target_days' => 'nullable|array',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);

        $habit->update($validated);

        return response()->json($habit);
    }

    /**
     * Remove the specified habit
     */
    public function destroy(Habit $habit): JsonResponse
    {
        $this->authorize('delete', $habit);

        $habit->delete();

        return response()->json(null, 204);
    }
}
