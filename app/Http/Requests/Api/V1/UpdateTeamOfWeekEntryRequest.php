<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamOfWeekEntryRequest extends FormRequest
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
            'category' => ['sometimes', 'string', 'max:100'],
            'season' => ['sometimes', 'string', 'max:20'],
            'day_label' => ['sometimes', 'string', 'max:100'],
            'line' => ['sometimes', 'integer', 'between:1,5'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:5'],
            'player_name' => ['sometimes', 'string', 'max:255'],
            'team_name' => ['sometimes', 'string', 'max:255'],
            'team_logo' => ['nullable', 'string', 'max:2048'],
        ];
    }
}
