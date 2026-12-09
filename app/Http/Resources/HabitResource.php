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
            'icon' => $this->icon,
            'color' => $this->color,
            'frequency' => $this->frequency,
            'reminder_time' => $this->reminder_time,
            'current_streak' => $this->current_streak,
            'longest_streak' => $this->longest_streak,
            'total_completions' => $this->total_completions,
            'created_at' => $this->created_at->toIso8601String(),
            'logs' => HabitLogResource::collection($this->whenLoaded('logs')),
        ];
    }
}
