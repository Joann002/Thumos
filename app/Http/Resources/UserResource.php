<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'stats' => [
                'habits_count' => $this->whenLoaded('habits', fn() => $this->habits->count()),
                'goals_count' => $this->whenLoaded('goals', fn() => $this->goals->count()),
                'journal_entries_count' => $this->whenLoaded('journalEntries', fn() => $this->journalEntries->count()),
            ],
        ];
    }
}
