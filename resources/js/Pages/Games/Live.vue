<template>
    <GuestLayout>
        <Head :title="'Live'" />

        <!-- Такой же блок на всю высоту экрана, как на главной -->
        <div class="min-h-[calc(100vh-7.5rem)] sm:min-h-[calc(100vh-4rem)] flex flex-col">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex-1 flex flex-col">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex-1 flex flex-col">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-semibold text-gray-900">
                                Текущие матчи
                            </h2>
                            <span class="text-sm text-gray-500">Live</span>
                        </div>
                    </div>

                    <!-- Список матчей — выравнивание по верху -->
                    <div class="p-6 flex-1">
                        <div v-if="liveGames.length > 0" class="divide-y divide-gray-100">
                            <GameListItem
                                v-for="game in liveGames"
                                :key="game.id"
                                :game="game"
                            />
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
    import GameListItem from '@/Components/GameListItem.vue';
    import { Head } from '@inertiajs/vue3';

    defineProps({
        liveGames: {
            type: Array,
            default: () => [],
        },
    });
</script>
