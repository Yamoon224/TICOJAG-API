<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgrammeMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'club_id' => ['required', 'integer', 'exists:clubs,id'],
            'competition' => ['required', 'string', 'max:255'],
            'season' => ['required', 'string', 'max:20'],
            'day_label' => ['required', 'string', 'max:100'],
            'match_date' => ['required', 'date'],
            'match_time' => ['required', 'string', 'max:10'],
            'home_team' => ['required', 'string', 'max:255'],
            'home_logo' => ['nullable', 'string', 'max:2048'],
            'away_team' => ['required', 'string', 'max:255'],
            'away_logo' => ['nullable', 'string', 'max:2048'],
            'home_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'away_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'stadium' => ['nullable', 'string', 'max:255'],
        ];
    }
}
