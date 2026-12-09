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
            'title' => $this->title,
            'description' => $this->description,
            'target_date' => $this->target_date?->format('Y-m-d'),
            'status' => $this->status,
            'icon' => $this->icon,
            'color' => $this->color,
            'progress_percentage' => $this->progress_percentage,
            'created_at' => $this->created_at->toIso8601String(),
            'tasks' => GoalTaskResource::collection($this->whenLoaded('tasks')),
        ];
    }
}
