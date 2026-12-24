<template>
    <GuestLayout>
        <Head :title="title" />

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="mb-4 flex items-center justify-between">
                    <Link
                        :href="route('home')"
                        class="text-sm text-blue-600 hover:underline"
                    >
                        ← На главную
                    </Link>
                    <Link
                        v-if="isAdmin"
                        :href="route('games.edit', game.id)"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm"
                    >
                        Редактировать
                    </Link>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Турнир (ссылка) · тур · время — мелким шрифтом по центру, над счётом -->
                        <div class="mb-6 text-center text-xs text-gray-500">
                            <Link
                                v-if="tournament"
                                :href="route('tournaments.show', tournament.id)"
                                class="text-blue-600 hover:underline"
                            >
                                {{ tournament.name }}
                            </Link>
                            <span v-if="tournament && metaLine"> · </span>
                            <span v-if="metaLine">{{ metaLine }}</span>
                        </div>

                        <!-- Команды по бокам, счёт в середине -->
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0 flex-1 text-right text-lg font-medium text-gray-900 truncate">
                                {{ game.home_team?.name || '?' }}
                            </div>

                            <div
                                class="shrink-0 px-2 text-3xl font-bold tabular-nums"
                                :class="scoreClass(game)"
                            >
                                {{ scoreText(game) }}
                            </div>

                            <div class="min-w-0 flex-1 text-lg font-medium text-gray-900 truncate">
                                {{ game.away_team?.name || '?' }}
                            </div>
                        </div>

                        <!-- Место -->
                        <div
                            v-if="game.venue"
                            class="mt-6 pt-4 border-t border-gray-100 text-center text-sm text-gray-500"
                        >
                            {{ game.venue }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import { computed } from 'vue';
    import { Head, Link, usePage } from '@inertiajs/vue3';
    import GuestLayout from '@/Layouts/GuestLayout.vue';

    const page = usePage();

    // Ссылка на редактирование матча доступна только администраторам
    const isAdmin = computed(() => !!page.props.auth?.user?.is_admin);

    const props = defineProps({
        game: {
            type: Object,
            required: true,
        },
    });

    const title = computed(() => {
        const home = props.game.home_team?.name;
        const away = props.game.away_team?.name;

        return home && away ? `${home} — ${away}` : 'Матч';
    });

    const tournament = computed(() => props.game.round?.stage?.season?.tournament ?? null);

    // Тур · время начала
    const metaLine = computed(() => [
        props.game.round?.name,
        props.game.time,
    ].filter(Boolean).join(' · '));

    // Та же логика, что на главной: до старта "- -",
    // в процессе — красный счёт, завершён — чёрный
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
