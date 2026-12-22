<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayGames = Game::with([
            'homeTeam',
            'awayTeam',
            'round.stage.season.tournament'
        ])
            ->whereDate('start_time', $today)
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
        // по времени сохраняется (orderBy выше)
        $gamesByTournament = $todayGames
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

        return Inertia::render('Welcome', [
            'gamesByTournament' => $gamesByTournament,
            // Дата для заголовка формируется из того же $today,
            // по которому отфильтрованы матчи — заголовок и список
            // всегда согласованы
            'today' => Str::ucfirst($today->locale('ru')->isoFormat('dddd, D MMMM YYYY')),
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }
}
