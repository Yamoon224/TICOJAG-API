<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamOfWeekEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'club_id' => $this->club_id,
            'competition' => $this->competition,
            'category' => $this->category,
            'season' => $this->season,
            'day_label' => $this->day_label,
            'line' => $this->line,
            'sort_order' => $this->sort_order,
            'player_name' => $this->player_name,
            'team_name' => $this->team_name,
            'team_logo' => $this->team_logo,
        ];
    }
}
