<template>
    <GuestLayout>
        <Head :title="title" />

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <Link
                    :href="route('home')"
                    class="inline-block mb-4 text-sm text-blue-600 hover:underline"
                >
                    ← На главную
                </Link>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Турнир · тур · время — мелким шрифтом по центру, над счётом -->
                        <div class="mb-6 text-center text-xs text-gray-500">
                            {{ metaLine }}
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
    import { Head, Link } from '@inertiajs/vue3';
    import GuestLayout from '@/Layouts/GuestLayout.vue';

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

    // Турнир · тур · время начала
    const metaLine = computed(() => [
        props.game.round?.stage?.season?.tournament?.name,
        props.game.round?.name,
        props.game.time,
    ].filter(Boolean).join(' · '));

    // Та же логика, что на главной: до старта "- -",
    // в процессе — красный счёт, завершён — чёрный
    const scoreText = (game) => {
        if (game.status === 'in_progress' || game.status === 'completed') {
            return `${game.home_score ?? 0} - ${game.away_score ?? 0}`;
        }

        return '- -';
    };

    const scoreClass = (game) => {
        if (game.status === 'in_progress') return 'text-red-600';
        if (game.status === 'completed') return 'text-black';

        return 'text-gray-300';
    };
</script>
