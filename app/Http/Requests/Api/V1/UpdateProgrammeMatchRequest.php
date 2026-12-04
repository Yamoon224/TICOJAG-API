<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgrammeMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'club_id' => ['sometimes', 'integer', 'exists:clubs,id'],
            'competition' => ['sometimes', 'string', 'max:255'],
            'season' => ['sometimes', 'string', 'max:20'],
            'day_label' => ['sometimes', 'string', 'max:100'],
            'match_date' => ['sometimes', 'date'],
            'match_time' => ['sometimes', 'string', 'max:10'],
            'home_team' => ['sometimes', 'string', 'max:255'],
            'home_logo' => ['nullable', 'string', 'max:2048'],
            'away_team' => ['sometimes', 'string', 'max:255'],
            'away_logo' => ['nullable', 'string', 'max:2048'],
            'home_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'away_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'stadium' => ['nullable', 'string', 'max:255'],
        ];
    }
}
