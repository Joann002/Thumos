<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatisticsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'habits' => [
                'total' => $this->resource['habits']['total_habits'] ?? 0,
                'active' => $this->resource['habits']['active_habits'] ?? 0,
                'completions' => $this->resource['habits']['total_completions'] ?? 0,
                'average_streak' => round($this->resource['habits']['average_streak'] ?? 0, 1),
            ],
            'goals' => [
                'total' => $this->resource['goals']['total_goals'] ?? 0,
                'active' => $this->resource['goals']['active_goals'] ?? 0,
                'completed' => $this->resource['goals']['completed_goals'] ?? 0,
                'completion_rate' => round($this->resource['goals']['completion_rate'] ?? 0, 1),
            ],
            'journal' => [
                'total_entries' => $this->resource['journal']['total_entries'] ?? 0,
                'average_mood' => round($this->resource['journal']['average_mood'] ?? 0, 1),
            ],
        ];
    }
}
