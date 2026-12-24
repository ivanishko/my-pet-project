<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Round;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GameController extends Controller
{
    /**
     * Страница матча (публичный просмотр)
     */
    public function show(Game $game)
    {
        $game->load(['homeTeam', 'awayTeam', 'round.stage.season.tournament']);

        return Inertia::render('Games/Show', [
            'game' => [
                ...$game->toArray(),
                // Дата и время форматируем на сервере в таймзоне приложения:
                // Laravel сериализует start_time в UTC
                'date' => $game->start_time?->locale('ru')->isoFormat('D MMMM YYYY'),
                'time' => $game->start_time?->format('H:i'),
            ],
        ]);
    }

    /**
     * Все игры (публичный список)
     */
    public function index()
    {
        $games = Game::with(['homeTeam', 'awayTeam', 'round.stage.season.tournament'])
            ->orderByDesc('start_time')
            ->get()
            ->map(fn (Game $game) => [
                ...$game->toArray(),
                // Время и дату форматируем на сервере в таймзоне приложения
                'time' => $game->start_time?->format('H:i'),
                'date' => $game->start_time?->locale('ru')->isoFormat('D MMMM YYYY'),
            ]);

        return Inertia::render('Games/Index', [
            'games' => $games,
        ]);
    }

    /**
     * Избранное — заглушка, появится позже
     */
    public function favorites()
    {
        return Inertia::render('Games/Favorites');
    }

    /**
     * Текущие (идущие прямо сейчас) матчи для раздела Live
     */
    public function live()
    {
        $liveGames = Game::with(['homeTeam', 'awayTeam', 'round.stage.season.tournament'])
            ->where('status', 'in_progress')
            ->orderByDesc('start_time')
            ->get()
            ->map(fn (Game $game) => [
                ...$game->toArray(),
                // Время форматируем на сервере в таймзоне приложения
                'time' => $game->start_time?->format('H:i'),
            ]);

        return Inertia::render('Games/Live', [
            'liveGames' => $liveGames,
        ]);
    }

    /**
     * Обновление игры (счет, время, статус)
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'home_score' => 'nullable|integer|min:0',
            'away_score' => 'nullable|integer|min:0',
            'start_time' => 'nullable|date',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,in_progress,completed,postponed,cancelled',
        ]);

        if ($validated['status'] === 'completed' &&
            ($validated['home_score'] === null || $validated['away_score'] === null)) {
            return back()->withErrors(['score' => 'Для завершения игры укажите счет']);
        }

        $game->update($validated);

        return redirect()
            ->back()
            ->with('status', 'Игра успешно обновлена');
    }

    /**
     * Массовое обновление игр тура
     */
    public function updateMultiple(Request $request, Round $round)
    {
        $validated = $request->validate([
            'games' => 'required|array',
            'games.*.id' => 'required|exists:games,id',
            'games.*.home_score' => 'nullable|integer|min:0',
            'games.*.away_score' => 'nullable|integer|min:0',
            'games.*.start_time' => 'nullable|date',
            'games.*.venue' => 'nullable|string|max:255',
            'games.*.status' => 'required|in:scheduled,in_progress,completed,postponed,cancelled',
        ]);

        foreach ($validated['games'] as $gameData) {
            $game = Game::find($gameData['id']);
            $game->update($gameData);
        }

        return redirect()
            ->back()
            ->with('status', 'Игры успешно обновлены');
    }
}
