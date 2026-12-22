<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Federation;
use App\Models\Round;
use App\Models\Game;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TournamentController extends Controller
{
    /**
     * Список всех турниров (публичный)
     */
    public function index()
    {
        // Сортировка по месту проведения, турниры без места — в конец
        $tournaments = Tournament::with('federation')
            ->orderByRaw('location IS NULL')
            ->orderBy('location')
            ->get();

        $federations = Federation::orderBy('name')->get();

        return Inertia::render('Tournaments/Index', [
            'tournaments' => $tournaments,
            'federations' => $federations,
            'status' => session('status'),
        ]);
    }

    /**
     * Форма создания турнира
     */
    public function create()
    {
        // Получаем все федерации для выпадающего списка
        $federations = Federation::orderBy('name')->get();

        return Inertia::render('Tournaments/Create', [
            'federations' => $federations,
            'status' => session('status'),
        ]);
    }

    /**
     * Сохранение нового турнира
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'federation_id' => 'required|exists:federations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:individual,team,mixed',
            'status' => 'required|in:active,inactive,completed',
            'image' => 'nullable|image|max:2048',
        ]);

        $tournament = Tournament::create($validated);

        return redirect()
            ->route('tournaments.index')
            ->with('status', 'Турнир успешно создан');
    }

    /**
     * Просмотр конкретного турнира
     */
    public function show(Request $request, Tournament $tournament)
    {
        $tournament->load([
            'federation',
            'seasons' => fn ($query) => $query->orderByDesc('start_date'),
        ]);

        $seasons = $tournament->seasons;

        // Текущий сезон: явный флаг is_current, затем активный по датам,
        // иначе последний по дате начала
        $currentSeason = $seasons->firstWhere('is_current', true)
            ?? $seasons->first(fn ($season) => $season->start_date && $season->end_date && $season->isCurrent())
            ?? $seasons->first();

        // Выбранный сезон из ?season=, по умолчанию текущий
        $selectedSeason = null;
        if ($request->filled('season')) {
            $selectedSeason = $seasons->firstWhere('id', (int) $request->query('season'));
        }
        $selectedSeason = $selectedSeason ?? $currentSeason;

        // Матчи выбранного сезона, сгруппированные по турам
        $rounds = collect();
        if ($selectedSeason) {
            $selectedSeason->load([
                'stages.rounds' => function ($query) {
                    $query->with(['games.homeTeam', 'games.awayTeam'])->orderBy('order');
                },
            ]);

            $rounds = $selectedSeason->stages
                ->flatMap(fn ($stage) => $stage->rounds)
                ->map(fn (Round $round) => [
                    'id' => $round->id,
                    'name' => $round->name,
                    'games' => $round->games->map(fn (Game $game) => [
                        ...$game->toArray(),
                        // Время форматируем на сервере в таймзоне приложения
                        'time' => $game->start_time?->format('H:i'),
                    ])->values(),
                ])
                ->values();
        }

        return Inertia::render('Tournaments/Show', [
            'tournament' => $tournament,
            'seasons' => $seasons->map(fn ($season) => [
                'id' => $season->id,
                'name' => $season->name,
                'is_current' => $currentSeason && $season->id === $currentSeason->id,
            ])->values(),
            'selectedSeason' => $selectedSeason ? [
                'id' => $selectedSeason->id,
                'name' => $selectedSeason->name,
                'rounds' => $rounds,
            ] : null,
            'seasonsCount' => $seasons->count(),
            'status' => session('status'),
        ]);
    }

    /**
     * Форма редактирования турнира
     */
    public function edit(Tournament $tournament)
    {
        $federations = Federation::orderBy('name')->get();

        return Inertia::render('Tournaments/Edit', [
            'tournament' => $tournament,
            'federations' => $federations,
            'status' => session('status'),
        ]);
    }

    /**
     * Обновление турнира
     */
    public function update(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'federation_id' => 'required|exists:federations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:individual,team,mixed',
            'status' => 'required|in:active,inactive,completed',
            'image' => 'nullable|image|max:2048',
        ]);

        $tournament->update($validated);

        return redirect()
            ->route('tournaments.index')
            ->with('status', 'Турнир успешно обновлен');
    }

    /**
     * Удаление турнира
     */
    public function destroy(Tournament $tournament)
    {
        // Проверяем, есть ли у турнира сезоны
        if ($tournament->seasons()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Нельзя удалить турнир, у которого есть сезоны');
        }

        $tournament->delete();

        return redirect()
            ->route('tournaments.index')
            ->with('status', 'Турнир успешно удален');
    }
}
