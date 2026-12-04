<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgrammeMatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'club_id' => $this->club_id,
            'competition' => $this->competition,
            'season' => $this->season,
            'day_label' => $this->day_label,
            'match_date' => $this->match_date?->format('Y-m-d'),
            'match_time' => $this->match_time,
            'home_team' => $this->home_team,
            'home_logo' => $this->home_logo,
            'home_score' => $this->home_score,
            'away_score' => $this->away_score,
            'away_team' => $this->away_team,
            'away_logo' => $this->away_logo,
            'stadium' => $this->stadium,
        ];
    }
}
