<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamOfWeekEntryRequest extends FormRequest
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
            'category' => ['required', 'string', 'max:100'],
            'season' => ['required', 'string', 'max:20'],
            'day_label' => ['required', 'string', 'max:100'],
            'line' => ['required', 'integer', 'between:1,5'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:5'],
            'player_name' => ['required', 'string', 'max:255'],
            'team_name' => ['required', 'string', 'max:255'],
            'team_logo' => ['nullable', 'string', 'max:2048'],
        ];
    }
}
