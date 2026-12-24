<template>
    <GuestLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Редактирование тура: {{ round.name }}
                    </h2>
                    <p v-if="metaLine" class="text-sm text-gray-500">
                        {{ metaLine }}
                    </p>
                </div>
                <Link
                    :href="returnTo"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm"
                >
                    ← Назад
                </Link>
            </div>
        </template>

        <Head :title="`Редактирование тура ${round.name}`" />

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div v-if="status" class="p-4 bg-green-100 text-green-700 rounded">
                    {{ status }}
                </div>
                <div v-if="error" class="p-4 bg-red-100 text-red-700 rounded">
                    {{ error }}
                </div>

                <!-- Данные тура -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Данные тура
                        </h3>

                        <form @submit.prevent="submitRound" class="space-y-4">
                            <div>
                                <label for="round_name" class="block text-sm font-medium text-gray-700">
                                    Название тура *
                                </label>
                                <input
                                    id="round_name"
                                    v-model="roundForm.name"
                                    type="text"
                                    placeholder="Тур 1, 1/8 финала и т.д."
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    required
                                />
                                <div v-if="roundForm.errors.name" class="text-red-500 text-sm mt-1">
                                    {{ roundForm.errors.name }}
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="round_status" class="block text-sm font-medium text-gray-700">
                                        Статус
                                    </label>
                                    <select
                                        id="round_status"
                                        v-model="roundForm.status"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                        <option value="upcoming">Предстоящий</option>
                                        <option value="active">Активный</option>
                                        <option value="completed">Завершен</option>
                                    </select>
                                    <div v-if="roundForm.errors.status" class="text-red-500 text-sm mt-1">
                                        {{ roundForm.errors.status }}
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="round_description" class="block text-sm font-medium text-gray-700">
                                    Описание
                                </label>
                                <textarea
                                    id="round_description"
                                    v-model="roundForm.description"
                                    rows="2"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                                <div v-if="roundForm.errors.description" class="text-red-500 text-sm mt-1">
                                    {{ roundForm.errors.description }}
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    :disabled="roundForm.processing"
                                >
                                    {{ roundForm.processing ? 'Сохранение...' : 'Сохранить' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Матчи тура -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Матчи тура ({{ games.length }})
                        </h3>

                        <div v-if="games.length > 0" class="divide-y divide-gray-100">
                            <div
                                v-for="game in games"
                                :key="game.id"
                                class="py-3 flex flex-wrap items-center justify-between gap-3"
                            >
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <Link
                                            :href="route('games.show', game.id)"
                                            class="font-medium text-gray-900 hover:text-blue-600"
                                        >
                                            {{ game.home_team?.name || '?' }}
                                        </Link>
                                        <span class="font-bold tabular-nums px-1">
                                            {{ scoreText(game) }}
                                        </span>
                                        <Link
                                            :href="route('games.show', game.id)"
                                            class="font-medium text-gray-900 hover:text-blue-600"
                                        >
                                            {{ game.away_team?.name || '?' }}
                                        </Link>
                                        <span
                                            :class="gameStatusClasses[game.status] || 'bg-gray-100 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-xs"
                                        >
                                            {{ gameStatusLabels[game.status] || game.status }}
                                        </span>
                                    </div>
                                    <div v-if="game.start_time || game.venue" class="mt-1 text-xs text-gray-400">
                                        {{ [formatDateTime(game.start_time), game.venue].filter(Boolean).join(' · ') }}
                                    </div>
                                </div>
                                <Link
                                    :href="route('games.edit', game.id)"
                                    class="text-blue-500 hover:text-blue-700 text-sm"
                                >
                                    Редактировать
                                </Link>
                            </div>
                        </div>

                        <div v-else class="text-sm text-gray-400">
                            Матчей пока нет
                        </div>
                    </div>
                </div>

                <!-- Добавить матч -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Добавить матч
                        </h3>

                        <div v-if="teams.length < 2" class="text-sm text-gray-500">
                            В сезоне недостаточно команд для добавления матчей.
                        </div>

                        <form v-else @submit.prevent="submitAddGame" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="home_team_id" class="block text-sm font-medium text-gray-700">
                                        Команда хозяев *
                                    </label>
                                    <select
                                        id="home_team_id"
                                        v-model="addGameForm.home_team_id"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required
                                    >
                                        <option value="">Выберите команду</option>
                                        <option
                                            v-for="team in teams"
                                            :key="team.id"
                                            :value="team.id"
                                            :disabled="team.id === addGameForm.away_team_id"
                                        >
                                            {{ team.name }}
                                        </option>
                                    </select>
                                    <div v-if="addGameForm.errors.home_team_id" class="text-red-500 text-sm mt-1">
                                        {{ addGameForm.errors.home_team_id }}
                                    </div>
                                </div>

                                <div>
                                    <label for="away_team_id" class="block text-sm font-medium text-gray-700">
                                        Команда гостей *
                                    </label>
                                    <select
                                        id="away_team_id"
                                        v-model="addGameForm.away_team_id"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required
                                    >
                                        <option value="">Выберите команду</option>
                                        <option
                                            v-for="team in teams"
                                            :key="team.id"
                                            :value="team.id"
                                            :disabled="team.id === addGameForm.home_team_id"
                                        >
                                            {{ team.name }}
                                        </option>
                                    </select>
                                    <div v-if="addGameForm.errors.away_team_id" class="text-red-500 text-sm mt-1">
                                        {{ addGameForm.errors.away_team_id }}
                                    </div>
                                </div>

                                <div>
                                    <label for="start_time" class="block text-sm font-medium text-gray-700">
                                        Дата и время начала
                                    </label>
                                    <input
                                        id="start_time"
                                        v-model="addGameForm.start_time"
                                        type="datetime-local"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                    <div v-if="addGameForm.errors.start_time" class="text-red-500 text-sm mt-1">
                                        {{ addGameForm.errors.start_time }}
                                    </div>
                                </div>

                                <div>
                                    <label for="venue" class="block text-sm font-medium text-gray-700">
                                        Место проведения
                                    </label>
                                    <input
                                        id="venue"
                                        v-model="addGameForm.venue"
                                        type="text"
                                        placeholder="Стадион, арена"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                    <div v-if="addGameForm.errors.venue" class="text-red-500 text-sm mt-1">
                                        {{ addGameForm.errors.venue }}
                                    </div>
                                </div>
                            </div>

                            <div v-if="addGameForm.errors.status" class="text-red-500 text-sm">
                                {{ addGameForm.errors.status }}
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                    :disabled="addGameForm.processing || !addGameForm.home_team_id || !addGameForm.away_team_id"
                                >
                                    {{ addGameForm.processing ? 'Добавление...' : 'Добавить матч' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Удаление тура -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Удаление тура
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ hasScoredGames
                                    ? 'Тур нельзя удалить: в нём есть матчи с заполненным счётом.'
                                    : 'Тур и все его матчи будут удалены.' }}
                            </p>
                        </div>
                        <button
                            type="button"
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="hasScoredGames"
                            @click="showDeleteConfirmation = true"
                        >
                            Удалить тур
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Подтверждение удаления тура -->
        <ConfirmationModal
            :show="showDeleteConfirmation"
            @confirmed="deleteRound"
            @close="showDeleteConfirmation = false"
        >
            <template #title>
                Удаление тура
            </template>
            <p>Вы действительно хотите удалить тур <strong>"{{ round.name }}"</strong>?</p>
            <p class="text-red-500 text-sm mt-2">
                Все матчи этого тура также будут удалены.
            </p>
        </ConfirmationModal>
    </GuestLayout>
</template>

<script setup>
    import { computed, ref } from 'vue';
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import ConfirmationModal from '@/Components/ConfirmationModal.vue';
    import { Head, Link, router, useForm } from '@inertiajs/vue3';

    const props = defineProps({
        round: {
            type: Object,
            required: true,
        },
        teams: {
            type: Array,
            default: () => [],
        },
        returnTo: {
            type: String,
            default: null,
        },
        status: {
            type: String,
            default: null,
        },
        error: {
            type: String,
            default: null,
        },
    });

    const games = computed(() => props.round.games || []);

    const returnTo = computed(() => props.returnTo || route('stages.show', props.round.stage_id));

    // Турнир · сезон · этап
    const metaLine = computed(() => {
        const stage = props.round.stage;
        const season = stage?.season;

        return [
            season?.tournament?.name,
            season?.name,
            stage?.name,
        ].filter(Boolean).join(' · ');
    });

    // Тур нельзя удалить, если в нём есть матчи с заполненным счётом
    const hasScoredGames = computed(() => games.value.some(
        (game) => game.home_score !== null || game.away_score !== null
    ));

    const roundForm = useForm({
        name: props.round.name || '',
        description: props.round.description || '',
        status: props.round.status || 'upcoming',
    });

    const addGameForm = useForm({
        home_team_id: '',
        away_team_id: '',
        start_time: '',
        venue: '',
    });

    const showDeleteConfirmation = ref(false);

    const gameStatusLabels = {
        scheduled: 'Запланирована',
        in_progress: 'В процессе',
        completed: 'Завершена',
        postponed: 'Перенесена',
        cancelled: 'Отменена',
        technical_defeat: 'Тех. поражение',
    };

    const gameStatusClasses = {
        scheduled: 'bg-gray-100 text-gray-700',
        in_progress: 'bg-red-100 text-red-700',
        completed: 'bg-green-100 text-green-700',
        postponed: 'bg-yellow-100 text-yellow-700',
        cancelled: 'bg-gray-100 text-gray-500',
        technical_defeat: 'bg-orange-100 text-orange-700',
    };

    const scoreText = (game) => {
        if (game.home_score !== null && game.away_score !== null) {
            return `${game.home_score} - ${game.away_score}`;
        }

        return '- : -';
    };

    const formatDateTime = (dateString) => {
        if (!dateString) return '';

        const date = new Date(dateString);
        if (Number.isNaN(date.getTime())) return '';

        return date.toLocaleString('ru-RU', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    };

    // URL страницы редактирования с сохранением адреса возврата
    const editUrlWithReturn = () => {
        const params = { round: props.round.id };
        if (props.returnTo) {
            params.return_to = props.returnTo;
        }

        return route('rounds.edit', params);
    };

    const submitRound = () => {
        roundForm
            .transform((data) => ({
                name: data.name,
                description: data.description || null,
                status: data.status,
                return_to: props.returnTo,
            }))
            .put(route('rounds.update', props.round.id));
    };

    const submitAddGame = () => {
        addGameForm
            .transform((data) => ({
                home_team_id: data.home_team_id,
                away_team_id: data.away_team_id,
                start_time: data.start_time || null,
                venue: data.venue || null,
                status: 'scheduled',
                return_to: editUrlWithReturn(),
            }))
            .post(route('rounds.games.store', props.round.id), {
                preserveScroll: true,
                onSuccess: () => {
                    addGameForm.reset();
                },
            });
    };

    const deleteRound = () => {
        const params = { round: props.round.id };
        if (props.returnTo) {
            params.return_to = props.returnTo;
        }

        router.delete(route('rounds.destroy', params), {
            onSuccess: () => {
                showDeleteConfirmation.value = false;
            },
            onError: (errors) => {
                alert('Ошибка при удалении тура: ' + JSON.stringify(errors));
                showDeleteConfirmation.value = false;
            },
        });
    };
</script>
