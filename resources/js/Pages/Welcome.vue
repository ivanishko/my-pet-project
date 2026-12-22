<template>
    <GuestLayout>
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-gray-100">
            <div class="max-w-7xl mx-auto py-2 px-4 sm:px-6 lg:px-8">
                <!-- Заголовок -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Добро пожаловать</h1>
                </div>

                <!-- Матчи на сегодня -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-900">
                                Матчи на сегодня
                            </h2>
                            <span class="text-sm text-gray-500">
                                {{ today }}
                            </span>
                        </div>

                        <div v-if="todayGames.length > 0">
                            <div
                                v-for="game in todayGames"
                                :key="game.id"
                                class="border-b border-gray-100 last:border-0 py-3 hover:bg-gray-50 transition"
                            >
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center space-x-4">
                                        <!-- Время (отформатировано на сервере в таймзоне приложения) -->
                                        <div class="text-sm font-medium text-gray-600 min-w-[80px]">
                                            {{ game.time || '--:--' }}
                                        </div>

                                        <!-- Команды -->
                                        <div class="flex items-center space-x-3">
                                            <span class="font-medium">{{ game.home_team?.name || '?' }}</span>
                                            <span class="text-gray-400 text-sm">vs</span>
                                            <span class="font-medium">{{ game.away_team?.name || '?' }}</span>
                                        </div>

                                        <!-- Место -->
                                        <span v-if="game.venue" class="text-sm text-gray-400">
                                            {{ game.venue }}
                                        </span>
                                    </div>

                                    <!-- Счет или статус -->
                                    <div class="flex items-center space-x-3">
                                        <div v-if="game.home_score !== null && game.away_score !== null" class="font-bold text-lg">
                                            {{ game.home_score }} - {{ game.away_score }}
                                        </div>
                                        <span v-else class="text-sm" :class="statusClass(game)">
                                            {{ statusLabel(game) }}
                                        </span>
                                        <span
                                            v-if="game.round?.stage?.season?.tournament"
                                            class="text-xs text-gray-400"
                                        >
                                            {{ game.round.stage.season.tournament.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-else class="text-center py-8">
                            <p class="text-gray-500">На сегодня матчей нет</p>
                            <p class="text-sm text-gray-400 mt-1">Приятного отдыха!</p>
                        </div>
                    </div>
                </div>


                <!-- Кнопки авторизации -->
                <div v-if="canLogin && !$page.props.auth.user" class="mt-8 text-center">
                    <Link
                        :href="route('login')"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition mr-4"
                    >
                        Войти
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition"
                    >
                        Регистрация
                    </Link>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { Link } from '@inertiajs/vue3';

    defineProps({
        todayGames: {
            type: Array,
            default: () => [],
        },
        today: {
            type: String,
            default: '',
        },
        canLogin: Boolean,
        canRegister: Boolean,
    });

    // Статусы матчей (совпадают с Game::getStatuses() на бэкенде)
    const statusLabels = {
        scheduled: 'Не сыграна',
        in_progress: 'В процессе',
        completed: 'Завершена',
        postponed: 'Перенесена',
        cancelled: 'Отменена',
    };

    const statusLabel = (game) => statusLabels[game.status] ?? 'Не сыграна';

    const statusClass = (game) => {
        const classes = {
            scheduled: 'text-gray-400',
            in_progress: 'text-green-600 font-medium',
            completed: 'text-gray-400',
            postponed: 'text-amber-600 font-medium',
            cancelled: 'text-red-600 font-medium',
        };

        return classes[game.status] ?? 'text-gray-400';
    };
</script>
