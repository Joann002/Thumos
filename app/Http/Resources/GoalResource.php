<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GoalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'deadline' => $this->deadline,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'tasks_count' => $this->whenCounted('tasks'),
            'completed_tasks_count' => $this->when(
                $request->include_stats,
                fn() => $this->tasks()->where('is_completed', true)->count()
            ),
            'progress_percentage' => $this->when(
                $request->include_stats,
                fn() => $this->calculateProgress()
            ),
            'tasks' => $this->whenLoaded('tasks'),
        ];
    }

    protected function calculateProgress(): float
    {
        $totalTasks = $this->tasks()->count();
        
        if ($totalTasks === 0) {
            return 0;
        }

        $completedTasks = $this->tasks()->where('is_completed', true)->count();
        
        return round(($completedTasks / $totalTasks) * 100, 2);
    }
}
