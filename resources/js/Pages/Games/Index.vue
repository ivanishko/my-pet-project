<template>
    <GuestLayout>
        <Head :title="'Все игры'" />

        <div class="min-h-[calc(100vh-7.5rem)] sm:min-h-[calc(100vh-4rem)] flex flex-col">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex-1 flex flex-col">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex-1 flex flex-col">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Все игры
                        </h2>
                    </div>

                    <!-- Игры, сгруппированные по датам, выравнивание по верху -->
                    <div class="p-6 flex-1">
                        <div v-if="groups.length > 0">
                            <div
                                v-for="group in groups"
                                :key="group.date"
                                class="mb-6 last:mb-0"
                            >
                                <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-gray-500">
                                    {{ group.date }}
                                </h3>

                                <div class="divide-y divide-gray-100">
                                    <div
                                        v-for="game in group.games"
                                        :key="game.id"
                                        class="flex items-center gap-2 px-4 py-3 transition hover:bg-gray-50"
                                    >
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

                                                <!-- Счёт: до старта дефисы, в процессе красный, завершён чёрный -->
                                                <div
                                                    class="shrink-0 text-lg font-bold tabular-nums"
                                                    :class="scoreClass(game)"
                                                >
                                                    {{ scoreText(game) }}
                                                </div>
                                            </div>

                                            <!-- Турнир и тур -->
                                            <div
                                                v-if="game.round?.stage?.season?.tournament"
                                                class="mt-1 pl-16 text-xs text-gray-400 truncate"
                                            >
                                                {{ [game.round.stage.season.tournament.name, game.round?.name].filter(Boolean).join(' · ') }}
                                            </div>
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-else class="text-center py-8">
                            <p class="text-gray-500">Игр пока нет</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import { computed } from 'vue';
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import FavoriteButton from '@/Components/FavoriteButton.vue';
    import { Head, Link } from '@inertiajs/vue3';

    const props = defineProps({
        games: {
            type: Array,
            default: () => [],
        },
    });

    // Группируем игры по датам (порядок: новые сверху — сервер уже отсортировал)
    const groups = computed(() => {
        const map = new Map();

        props.games.forEach((game) => {
            const date = game.date || 'Дата не указана';
            if (!map.has(date)) {
                map.set(date, []);
            }
            map.get(date).push(game);
        });

        return [...map.entries()].map(([date, games]) => ({ date, games }));
    });

    const scoreText = (game) => {
        if (['in_progress', 'completed', 'technical_defeat'].includes(game.status)) {
            return `${game.home_score ?? 0} - ${game.away_score ?? 0}`;
        }

        return '- -';
    };

    const scoreClass = (game) => {
        if (game.status === 'in_progress') return 'text-red-600';
        if (['completed', 'technical_defeat'].includes(game.status)) return 'text-black';

        return 'text-gray-300';
    };
</script>
