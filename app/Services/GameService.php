<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class GameService
{
    /**
     * Get all games with optional pagination.
     */
    public function getAllGames(?int $perPage = null): LengthAwarePaginator|Collection
    {
        $query = Game::query()->orderBy('id', 'desc');

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get a game by ID.
     */
    public function getGameById(int $id): ?Game
    {
        return Game::find($id);
    }

    /**
     * Create a new game.
     */
    public function createGame(array $data): Game
    {
        // Generate unique code if not provided
        if (empty($data['code'])) {
            $data['code'] = $this->generateUniqueCode();
        }

        // Set creator_id to authenticated admin
        if (Auth::check()) {
            $data['creator_id'] = Auth::id();
        }

        return Game::create($data);
    }

    /**
     * Generate a unique game code.
     */
    protected function generateUniqueCode(): string
    {
        do {
            $code = 'GAME-'.strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        } while (Game::where('code', $code)->exists());

        return $code;
    }

    /**
     * Update a game.
     */
    public function updateGame(Game $game, array $data): bool
    {
        return $game->update($data);
    }

    /**
     * Delete a game.
     */
    public function deleteGame(Game $game): bool
    {
        return $game->delete();
    }

    /**
     * Get games by status.
     */
    public function getGamesByStatus(int $status, ?int $perPage = null): LengthAwarePaginator|Collection
    {
        $query = Game::where('status', $status)->orderBy('id', 'desc');

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get a game by code.
     */
    public function getGameByCode(string $code): ?Game
    {
        return Game::where('code', $code)->first();
    }
}
