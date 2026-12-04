<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgrammeMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'club_id', 'competition', 'season', 'day_label', 'match_date', 'match_time',
        'home_team', 'home_logo', 'home_score', 'away_team', 'away_logo', 'away_score', 'stadium',
    ];

    protected $casts = ['match_date' => 'date:Y-m-d'];

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
}
