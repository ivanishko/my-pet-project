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
        return Inertia::render('Games/Index', [
            'games' => $this->gamesForList(),
        ]);
    }

    /**
     * Избранное.
     * Сами избранные матчи хранятся в LocalStorage браузера,
     * поэтому отдаём список всех игр и фильтруем на клиенте по ID.
     */
    public function favorites()
    {
        return Inertia::render('Games/Favorites', [
            'games' => $this->gamesForList(),
        ]);
    }

    /**
     * Список игр с отформатированными датой и временем
     */
    private function gamesForList()
    {
        return Game::with(['homeTeam', 'awayTeam', 'round.stage.season.tournament'])
            ->orderByDesc('start_time')
            ->get()
            ->map(fn (Game $game) => [
                ...$game->toArray(),
                // Время и дату форматируем на сервере в таймзоне приложения
                'time' => $game->start_time?->format('H:i'),
                'date' => $game->start_time?->locale('ru')->isoFormat('D MMMM YYYY'),
            ]);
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
     * Страница редактирования матча (только администратор)
     */
    public function edit(Game $game)
    {
        $game->load(['homeTeam', 'awayTeam', 'round.stage.season.tournament']);

        // Страница, откуда пришли на редактирование (для возврата после сохранения)
        $editUrl = route('games.edit', $game);
        $previous = url()->previous();
        $baseUrl = rtrim(url('/'), '/').'/';

        $returnTo = $previous
            && $previous !== $editUrl
            && str_starts_with($previous, $baseUrl)
            && ! str_starts_with($previous, $editUrl.'?')
                ? $previous
                : route('games.show', $game);

        return Inertia::render('Games/Edit', [
            'game' => $game,
            'returnTo' => $returnTo,
            'status' => session('status'),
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
            'status' => 'required|in:scheduled,in_progress,completed,postponed,cancelled,technical_defeat',
        ]);

        if ($validated['status'] === 'completed' &&
            ($validated['home_score'] === null || $validated['away_score'] === null)) {
            return back()->withErrors(['score' => 'Для завершения игры укажите счет']);
        }

        $game->update($validated);

        // Возврат на страницу, с которой пришли на редактирование
        // (из модалок этапа/сезона return_to не приходит — там обычный back)
        $returnTo = $request->input('return_to');
        $baseUrl = rtrim(url('/'), '/').'/';

        if (is_string($returnTo) && str_starts_with($returnTo, $baseUrl)) {
            return redirect()
                ->to($returnTo)
                ->with('status', 'Игра успешно обновлена');
        }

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
            'games.*.status' => 'required|in:scheduled,in_progress,completed,postponed,cancelled,technical_defeat',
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
