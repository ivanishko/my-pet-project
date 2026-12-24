<?php

namespace App\Services;

use App\Models\Game;
use App\Models\TournamentSeason;

class StandingsCalculator
{
    private const WIN_POINTS = 3;
    private const DRAW_POINTS = 1;

    /**
     * Турнирная таблица сезона.
     *
     * Победа — 3 очка, ничья — 1 очко, поражение — 0 очков.
     * При равенстве очков учитываются личные встречи:
     * сначала очки, затем разница мячей и забитые мячи в матчах
     * между командами с равным количеством очков. Если и после этого
     * команды равны — общая разница мячей, общие забитые мячи,
     * затем название команды.
     *
     * @return array<int, array<string, mixed>>
     */
    public function forSeason(TournamentSeason $season): array
    {
        $teams = $season->teams;

        // В зачёт идут завершённые матчи сезона (включая тех. поражение),
        // кроме матчей плей-офф
        $games = Game::query()
            ->whereIn('status', ['completed', 'technical_defeat'])
            ->whereNotNull('home_score')
            ->whereNotNull('away_score')
            ->whereHas('round.stage', function ($query) use ($season) {
                $query->where('season_id', $season->id)
                    ->where('type', '!=', 'playoff');
            })
            ->get();

        $table = [];
        $headToHead = [];

        foreach ($teams as $team) {
            $table[$team->id] = [
                'team_id' => $team->id,
                'team' => $team->name,
                'played' => 0,
                'won' => 0,
                'drawn' => 0,
                'lost' => 0,
                'goals_for' => 0,
                'goals_against' => 0,
                'goal_diff' => 0,
                'points' => 0,
            ];
        }

        foreach ($games as $game) {
            $homeId = $game->home_team_id;
            $awayId = $game->away_team_id;

            if (! isset($table[$homeId], $table[$awayId])) {
                continue;
            }

            $homeScore = (int) $game->home_score;
            $awayScore = (int) $game->away_score;

            $this->addGameResult($table[$homeId], $homeScore, $awayScore);
            $this->addGameResult($table[$awayId], $awayScore, $homeScore);

            $this->addHeadToHead($headToHead, $homeId, $awayId, $homeScore, $awayScore);
        }

        foreach ($table as &$row) {
            $row['goal_diff'] = $row['goals_for'] - $row['goals_against'];
        }
        unset($row);

        $rows = $this->sortTable(array_values($table), $headToHead);

        foreach ($rows as $index => &$row) {
            $row = ['position' => $index + 1] + $row;
        }
        unset($row);

        return $rows;
    }

    /**
     * Учёт результата матча в общей таблице для одной команды
     */
    private function addGameResult(array &$row, int $scored, int $conceded): void
    {
        $row['played']++;
        $row['goals_for'] += $scored;
        $row['goals_against'] += $conceded;

        if ($scored > $conceded) {
            $row['won']++;
            $row['points'] += self::WIN_POINTS;
        } elseif ($scored === $conceded) {
            $row['drawn']++;
            $row['points'] += self::DRAW_POINTS;
        } else {
            $row['lost']++;
        }
    }

    /**
     * Учёт результата матча в личных встречах обеих команд
     */
    private function addHeadToHead(array &$headToHead, int $homeId, int $awayId, int $homeScore, int $awayScore): void
    {
        $homePoints = match (true) {
            $homeScore > $awayScore => self::WIN_POINTS,
            $homeScore === $awayScore => self::DRAW_POINTS,
            default => 0,
        };

        $awayPoints = match (true) {
            $awayScore > $homeScore => self::WIN_POINTS,
            $homeScore === $awayScore => self::DRAW_POINTS,
            default => 0,
        };

        $this->accumulateHeadToHead($headToHead, $homeId, $awayId, $homePoints, $homeScore, $awayScore);
        $this->accumulateHeadToHead($headToHead, $awayId, $homeId, $awayPoints, $awayScore, $homeScore);
    }

    private function accumulateHeadToHead(
        array &$headToHead,
        int $teamId,
        int $opponentId,
        int $points,
        int $goalsFor,
        int $goalsAgainst
    ): void {
        $headToHead[$teamId][$opponentId] ??= [
            'points' => 0,
            'goals_for' => 0,
            'goals_against' => 0,
        ];

        $headToHead[$teamId][$opponentId]['points'] += $points;
        $headToHead[$teamId][$opponentId]['goals_for'] += $goalsFor;
        $headToHead[$teamId][$opponentId]['goals_against'] += $goalsAgainst;
    }

    /**
     * Сортировка таблицы: по очкам, а внутри групп с равными очками — по личным встречам
     */
    private function sortTable(array $rows, array $headToHead): array
    {
        usort($rows, fn ($a, $b) => $b['points'] <=> $a['points']);

        $result = [];
        $count = count($rows);

        for ($i = 0; $i < $count;) {
            $j = $i + 1;
            while ($j < $count && $rows[$j]['points'] === $rows[$i]['points']) {
                $j++;
            }

            $group = array_slice($rows, $i, $j - $i);

            if (count($group) > 1) {
                $group = $this->sortByHeadToHead($group, $headToHead);
            }

            $result = array_merge($result, $group);
            $i = $j;
        }

        return $result;
    }

    /**
     * Сортировка команд с равным количеством очков по личным встречам
     */
    private function sortByHeadToHead(array $group, array $headToHead): array
    {
        $teamIds = array_column($group, 'team_id');

        // Мини-таблица только по матчам между командами из группы
        $mini = [];
        foreach ($teamIds as $teamId) {
            $mini[$teamId] = ['points' => 0, 'goals_for' => 0, 'goals_against' => 0];
        }

        foreach ($teamIds as $teamId) {
            foreach ($teamIds as $opponentId) {
                if ($teamId === $opponentId) {
                    continue;
                }

                $meeting = $headToHead[$teamId][$opponentId] ?? null;
                if (! $meeting) {
                    continue;
                }

                $mini[$teamId]['points'] += $meeting['points'];
                $mini[$teamId]['goals_for'] += $meeting['goals_for'];
                $mini[$teamId]['goals_against'] += $meeting['goals_against'];
            }
        }

        usort($group, function ($a, $b) use ($mini) {
            $ma = $mini[$a['team_id']];
            $mb = $mini[$b['team_id']];

            $miniDiffA = $ma['goals_for'] - $ma['goals_against'];
            $miniDiffB = $mb['goals_for'] - $mb['goals_against'];

            $cmp = $mb['points'] <=> $ma['points'];
            if ($cmp === 0) {
                $cmp = $miniDiffB <=> $miniDiffA;
            }
            if ($cmp === 0) {
                $cmp = $mb['goals_for'] <=> $ma['goals_for'];
            }
            if ($cmp === 0) {
                $cmp = $b['goal_diff'] <=> $a['goal_diff'];
            }
            if ($cmp === 0) {
                $cmp = $b['goals_for'] <=> $a['goals_for'];
            }
            if ($cmp === 0) {
                $cmp = strcasecmp($a['team'], $b['team']);
            }

            return $cmp;
        });

        return $group;
    }
}
