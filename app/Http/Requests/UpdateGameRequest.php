<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGameRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:60'],
            'status' => ['sometimes', 'required', 'integer', Rule::in([Game::STATUS_WAITING, Game::STATUS_PROCESSING, Game::STATUS_ENDED])],
            'turn_time' => ['sometimes', 'required', 'integer', 'min:1'],
            'player_count' => ['sometimes', 'required', 'integer', 'min:1'],
            'citizen_count' => ['sometimes', 'required', 'integer', 'min:0'],
            'mafia_count' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The game name is required.',
            'name.max' => 'The game name must not exceed 60 characters.',
            'status.required' => 'The game status is required.',
            'status.in' => 'The game status must be 1 (waiting), 2 (processing), or 3 (ended).',
            'code.required' => 'The game code is required.',
            'code.unique' => 'This game code already exists.',
            'code.max' => 'The game code must not exceed 30 characters.',
            'turn_time.required' => 'The turn time is required.',
            'turn_time.integer' => 'The turn time must be an integer.',
            'turn_time.min' => 'The turn time must be at least 1.',
            'player_count.required' => 'The player count is required.',
            'player_count.integer' => 'The player count must be an integer.',
            'player_count.min' => 'The player count must be at least 1.',
            'citizen_count.required' => 'The citizen count is required.',
            'citizen_count.integer' => 'The citizen count must be an integer.',
            'citizen_count.min' => 'The citizen count must be at least 0.',
            'mafia_count.required' => 'The mafia count is required.',
            'mafia_count.integer' => 'The mafia count must be an integer.',
            'mafia_count.min' => 'The mafia count must be at least 0.',
        ];
    }
}
