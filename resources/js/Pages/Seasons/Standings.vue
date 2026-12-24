<template>
    <GuestLayout>
        <Head :title="`Турнирная таблица — ${season.name}`" />

        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Турнирная таблица
                    </h2>
                    <p class="text-sm text-gray-500">
                        {{ season.tournament?.name }}
                        <span v-if="season.tournament"> · </span>
                        {{ season.name }}
                    </p>
                </div>
                <div class="flex space-x-2">
                    <Link
                        v-if="season.tournament"
                        :href="route('tournaments.show', season.tournament.id)"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm"
                    >
                        К турниру
                    </Link>
                    <Link
                        :href="route('seasons.show', season.id)"
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm"
                    >
                        К сезону
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div v-if="standings.length > 0" class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500">
                                        <th class="py-2 pr-2 text-center w-10">#</th>
                                        <th class="py-2 pr-4 text-left">Команда</th>
                                        <th class="py-2 px-2 text-center" title="Игры">И</th>
                                        <th class="py-2 px-2 text-center" title="Победы">В</th>
                                        <th class="py-2 px-2 text-center" title="Ничьи">Н</th>
                                        <th class="py-2 px-2 text-center" title="Поражения">П</th>
                                        <th class="py-2 px-2 text-center" title="Забитые мячи">ГЗ</th>
                                        <th class="py-2 px-2 text-center" title="Пропущенные мячи">ГП</th>
                                        <th class="py-2 px-2 text-center" title="Разница мячей">РМ</th>
                                        <th class="py-2 pl-2 text-center font-bold text-gray-700" title="Очки">О</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr
                                        v-for="row in standings"
                                        :key="row.team_id"
                                        class="hover:bg-gray-50"
                                    >
                                        <td class="py-2 pr-2 text-center text-gray-500">
                                            {{ row.position }}
                                        </td>
                                        <td class="py-2 pr-4">
                                            <Link
                                                :href="route('teams.show', row.team_id)"
                                                class="font-medium text-gray-900 hover:text-blue-600"
                                            >
                                                {{ row.team }}
                                            </Link>
                                        </td>
                                        <td class="py-2 px-2 text-center">{{ row.played }}</td>
                                        <td class="py-2 px-2 text-center">{{ row.won }}</td>
                                        <td class="py-2 px-2 text-center">{{ row.drawn }}</td>
                                        <td class="py-2 px-2 text-center">{{ row.lost }}</td>
                                        <td class="py-2 px-2 text-center">{{ row.goals_for }}</td>
                                        <td class="py-2 px-2 text-center">{{ row.goals_against }}</td>
                                        <td class="py-2 px-2 text-center">
                                            {{ row.goal_diff > 0 ? `+${row.goal_diff}` : row.goal_diff }}
                                        </td>
                                        <td class="py-2 pl-2 text-center font-bold">
                                            {{ row.points }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else class="text-center py-8">
                            <p class="text-gray-500">В сезоне пока нет команд</p>
                        </div>

                        <p class="mt-4 text-xs text-gray-400">
                            За победу — 3 очка, за ничью — 1, за поражение — 0.
                            При равенстве очков учитываются личные встречи.
                        </p>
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
        season: {
            type: Object,
            required: true,
        },
        standings: {
            type: Array,
            default: () => [],
        },
    });
</script>
