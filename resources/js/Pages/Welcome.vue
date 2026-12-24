<template>
    <GuestLayout>
        <!-- Центральный блок на всю высоту экрана (минус меню и календарь) -->
        <div class="min-h-[calc(100vh-10.5rem)] sm:min-h-[calc(100vh-7rem)] flex flex-col">
            <!-- Календарь дат с матчами -->
            <MatchCalendar :match-dates="matchDates" :selected-date="selectedDate" />

            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex-1 flex flex-col">
                <!-- Матчи выбранной даты -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex-1 flex flex-col">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-semibold text-gray-900">
                                {{ isToday ? 'Матчи на сегодня' : `Матчи на ${selectedDateLabel}` }}
                            </h2>
                        </div>
                    </div>

                    <!-- Список матчей — выравнивание по верху -->
                    <div class="p-6 flex-1">
                        <div v-if="gamesByTournament.length > 0">
                            <div
                                v-for="group in gamesByTournament"
                                :key="group.tournament"
                                class="mb-6 last:mb-0"
                            >
                                <!-- Название турнира -->
                                <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-gray-500">
                                    {{ group.tournament }}
                                </h3>

                                <!-- Матчи турнира -->
                                <div class="divide-y divide-gray-100">
                                    <GameListItem
                                        v-for="game in group.games"
                                        :key="game.id"
                                        :game="game"
                                    />
                                </div>
                            </div>
                        </div>

                        <div v-else class="text-center py-8">
                            <p class="text-gray-500">
                                {{ isToday ? 'На сегодня матчей нет' : 'На эту дату матчей нет' }}
                            </p>
                            <p class="text-sm text-gray-400 mt-1">Приятного отдыха!</p>
                        </div>
                    </div>
                </div>

                <!-- Кнопки авторизации -->
                <div v-if="canLogin && !$page.props.auth.user" class="mt-4 text-center">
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
    import MatchCalendar from '@/Components/MatchCalendar.vue';
    import GameListItem from '@/Components/GameListItem.vue';
    import { Link } from '@inertiajs/vue3';

    defineProps({
        gamesByTournament: {
            type: Array,
            default: () => [],
        },
        matchDates: {
            type: Array,
            default: () => [],
        },
        selectedDate: {
            type: String,
            default: '',
        },
        isToday: {
            type: Boolean,
            default: true,
        },
        today: {
            type: String,
            default: '',
        },
        selectedDateLabel: {
            type: String,
            default: '',
        },
        canLogin: Boolean,
        canRegister: Boolean,
    });
</script>
