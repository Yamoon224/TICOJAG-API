<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamOfWeekEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'club_id', 'competition', 'category', 'season', 'day_label', 'line', 'sort_order', 'player_name', 'team_name', 'team_logo',
    ];

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
}
