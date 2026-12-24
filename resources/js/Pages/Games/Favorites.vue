<template>
    <GuestLayout>
        <Head :title="'Избранное'" />

        <div class="min-h-[calc(100vh-7.5rem)] sm:min-h-[calc(100vh-4rem)] flex flex-col">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex-1 flex flex-col">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex-1 flex flex-col">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Избранное
                        </h2>
                    </div>

                    <!-- Избранные матчи, сгруппированные по датам -->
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
                                    <GameListItem
                                        v-for="game in group.games"
                                        :key="game.id"
                                        :game="game"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Заглушка, когда избранных матчей нет -->
                        <div v-else class="flex flex-col items-center justify-center text-center py-8">
                            <svg
                                class="h-12 w-12 text-gray-300"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <p class="mt-4 text-gray-500">Здесь появятся избранные матчи</p>
                            <p class="text-sm text-gray-400 mt-1">Нажмите на звёздочку слева от матча</p>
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
    import GameListItem from '@/Components/GameListItem.vue';
    import { isFavorite } from '@/composables/useFavorites';
    import { Head } from '@inertiajs/vue3';

    const props = defineProps({
        games: {
            type: Array,
            default: () => [],
        },
    });

    // Оставляем только избранные матчи (ID хранятся в LocalStorage)
    const favoriteGames = computed(() => props.games.filter(
        (game) => isFavorite(game.id)
    ));

    // Группируем игры по датам (порядок: новые сверху — сервер уже отсортировал)
    const groups = computed(() => {
        const map = new Map();

        favoriteGames.value.forEach((game) => {
            const date = game.date || 'Дата не указана';
            if (!map.has(date)) {
                map.set(date, []);
            }
            map.get(date).push(game);
        });

        return [...map.entries()].map(([date, games]) => ({ date, games }));
    });
</script>
