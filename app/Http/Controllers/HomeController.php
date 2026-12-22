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
            ->orderBy('start_time')
            ->get()
            ->map(fn (Game $game) => [
                ...$game->toArray(),
                // Laravel сериализует start_time в UTC (16:01Z), поэтому
                // время для показа форматируем на сервере в таймзоне
                // приложения (Europe/Moscow)
                'time' => $game->start_time?->format('H:i'),
            ]);

        return Inertia::render('Welcome', [
            'todayGames' => $todayGames,
            // Дата для заголовка формируется из того же $today,
            // по которому отфильтрованы матчи — заголовок и список
            // всегда согласованы
            'today' => Str::ucfirst($today->locale('ru')->isoFormat('dddd, D MMMM YYYY')),
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }
}
