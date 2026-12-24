<script setup>
    import { Link } from '@inertiajs/vue3';
    import FavoriteButton from '@/Components/FavoriteButton.vue';

    defineProps({
        game: {
            type: Object,
            required: true,
        },
    });

    // Статусы, при которых матч уже начался и показывается счёт
    const isStarted = (game) => ['in_progress', 'completed', 'technical_defeat'].includes(game.status);

    const scoreTextHome = (game) => isStarted(game) ? `${game.home_score ?? 0}` : '-';
    const scoreTextGuest = (game) => isStarted(game) ? `${game.away_score ?? 0}` : '-';

    // Счёт: до старта серые дефисы, в процессе красный, завершён чёрный
    const scoreClass = (game) => {
        if (game.status === 'in_progress') return 'text-red-600';
        if (['completed', 'technical_defeat'].includes(game.status)) return 'text-black';

        return 'text-gray-300';
    };
</script>

<template>
    <div class="flex items-center gap-2 px-4 py-3 transition hover:bg-gray-50">
        <!-- В избранное -->
        <FavoriteButton :game-id="game.id" />

        <Link
            :href="route('games.show', game.id)"
            class="block min-w-0 flex-1"
        >
            <div class="flex items-center gap-4">
                <!-- Время -->
                <div class="w-12 shrink-0 text-sm font-medium text-gray-600">
                    {{ game.time || '--:--' }}
                </div>

                <!-- Команды -->
                <div class="min-w-0 flex-1 space-y-0.5">
                    <div class="truncate font-medium text-gray-900">
                        {{ game.home_team?.name || '?' }}
                    </div>
                    <div class="truncate font-medium text-gray-900">
                        {{ game.away_team?.name || '?' }}
                    </div>
                </div>

                <!-- Счёт -->
                <div
                    class="shrink-0 text-lg font-bold tabular-nums"
                    :class="scoreClass(game)"
                >
                    <div>{{ scoreTextHome(game) }}</div>
                    <div>{{ scoreTextGuest(game) }}</div>
                </div>
            </div>
        </Link>
    </div>
</template>
