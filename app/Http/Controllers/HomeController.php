<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Выбранная дата (?date=YYYY-MM-DD), по умолчанию сегодня
        $selected = Carbon::today();
        if ($request->filled('date') && strtotime($request->query('date')) !== false) {
            $selected = Carbon::parse($request->query('date'))->startOfDay();
        }

        $selectedGames = Game::with([
            'homeTeam',
            'awayTeam',
            'round.stage.season.tournament'
        ])
            ->whereDate('start_time', $selected)
            ->get()
            // Сначала по номеру тура, внутри тура — по времени начала
            ->sortBy([
                ['round.order', 'asc'],
                ['start_time', 'asc'],
            ])
            ->values()
            ->map(fn (Game $game) => [
                ...$game->toArray(),
                // Laravel сериализует start_time в UTC, поэтому время
                // для показа форматируем на сервере в таймзоне приложения
                'time' => $game->start_time?->format('H:i'),
            ]);

        // Группируем матчи по турнирам; внутри группы порядок
        // по времени сохраняется
        $gamesByTournament = $selectedGames
            ->groupBy(fn (array $game) => data_get(
                $game,
                'round.stage.season.tournament.name',
                'Другие матчи'
            ))
            ->map(fn ($games, $tournament) => [
                'tournament' => $tournament,
                'games' => $games->values(),
            ])
            ->values();

        // Даты, в которые есть матчи — для календаря
        // (дни без матчей не показываем)
        $matchDates = Game::whereNotNull('start_time')
            ->selectRaw('DATE(start_time) AS match_date')
            ->distinct()
            ->orderBy('match_date')
            ->pluck('match_date')
            ->values();

        return Inertia::render('Welcome', [
            'gamesByTournament' => $gamesByTournament,
            'matchDates' => $matchDates,
            'selectedDate' => $selected->format('Y-m-d'),
            'isToday' => $selected->isToday(),
            // Заголовок формируется из той же даты, по которой
            // отфильтрованы матчи — заголовок и список всегда согласованы
            'today' => Str::ucfirst($selected->locale('ru')->isoFormat('dddd, D MMMM YYYY')),
            'selectedDateLabel' => $selected->locale('ru')->isoFormat('D MMMM YYYY'),
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }
}
