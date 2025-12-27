<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected GameService $gameService) {}

    /**
     * Display a listing of the games.
     */
    public function index(Request $request): View
    {
        $perPage = $request->query('per_page', 15);
        $games = $this->gameService->getAllGames($perPage);

        return view('admin.games.index', compact('games'));
    }

    /**
     * Show the form for creating a new game.
     */
    public function create(): View
    {
        return view('admin.games.create');
    }

    /**
     * Store a newly created game in storage.
     */
    public function store(CreateGameRequest $request): RedirectResponse
    {
        $this->gameService->createGame($request->validated());

        return redirect()->route('games.index')
            ->with('success', 'بازی با موفقیت ایجاد شد.');
    }

    /**
     * Display the specified game.
     */
    public function show(int $id): View|RedirectResponse
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return redirect()->route('games.index')
                ->with('error', 'بازی یافت نشد.');
        }

        return view('admin.games.show', compact('game'));
    }

    /**
     * Show the form for editing the specified game.
     */
    public function edit(int $id): View|RedirectResponse
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return redirect()->route('games.index')
                ->with('error', 'بازی یافت نشد.');
        }

        return view('admin.games.edit', compact('game'));
    }

    /**
     * Update the specified game in storage.
     */
    public function update(UpdateGameRequest $request, int $id): RedirectResponse
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return redirect()->route('games.index')
                ->with('error', 'بازی یافت نشد.');
        }

        $this->gameService->updateGame($game, $request->validated());

        return redirect()->route('games.index')
            ->with('success', 'بازی با موفقیت به‌روزرسانی شد.');
    }

    /**
     * Remove the specified game from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return redirect()->route('games.index')
                ->with('error', 'بازی یافت نشد.');
        }

        $this->gameService->deleteGame($game);

        return redirect()->route('games.index')
            ->with('success', 'بازی با موفقیت حذف شد.');
    }
}
