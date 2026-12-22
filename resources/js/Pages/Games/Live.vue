<template>
    <GuestLayout>
        <Head :title="'Live'" />

        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Live — текущие матчи
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div v-if="liveGames.length > 0" class="divide-y divide-gray-100">
                            <Link
                                v-for="game in liveGames"
                                :key="game.id"
                                :href="route('games.show', game.id)"
                                class="block px-4 py-3 transition hover:bg-gray-50"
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

                                    <!-- Счёт: матчи здесь всегда идут — красный -->
                                    <div class="shrink-0 text-lg font-bold tabular-nums text-red-600">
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

                        <div v-else class="text-center py-8">
                            <p class="text-gray-500">Сейчас матчи не идут</p>
                            <p class="text-sm text-gray-400 mt-1">Загляните позже</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { Head, Link } from '@inertiajs/vue3';

    defineProps({
        liveGames: {
            type: Array,
            default: () => [],
        },
    });

    const scoreText = (game) => `${game.home_score ?? 0} - ${game.away_score ?? 0}`;
</script>
