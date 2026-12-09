<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GoalTaskResource extends JsonResource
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
            'goal_id' => $this->goal_id,
            'title' => $this->title,
            'completed' => $this->completed,
            'completed_at' => $this->completed_at?->toIso8601String(),
            'order' => $this->order,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
