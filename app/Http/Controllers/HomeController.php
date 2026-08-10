<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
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
        ->get();

        // Группируем по времени для удобства
        $gamesByTime = $todayGames->groupBy(function($game) {
            return $game->start_time ? $game->start_time->format('H:i') : 'Время не указано';
        });

        return Inertia::render('Welcome', [
            'todayGames' => $todayGames,
            'gamesByTime' => $gamesByTime,
            'hasGames' => $todayGames->count() > 0,
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);
    }
}
