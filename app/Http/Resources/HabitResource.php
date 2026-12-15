<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HabitResource extends JsonResource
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
            'frequency' => $this->frequency,
            'target_days' => $this->target_days,
            'reminder_time' => $this->reminder_time,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'current_streak' => $this->when(
                $request->include_stats,
                fn() => app(\App\Services\StreakCalculator::class)->calculate($this->resource)
            ),
            'logs_count' => $this->whenCounted('logs'),
            'recent_logs' => $this->whenLoaded('logs', fn() => $this->logs->take(7)),
        ];
    }
}
