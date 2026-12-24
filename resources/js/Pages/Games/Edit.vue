<template>
    <GuestLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Редактирование матча
                    </h2>
                    <p v-if="metaLine" class="text-sm text-gray-500">
                        {{ metaLine }}
                    </p>
                </div>
                <Link
                    :href="route('games.show', game.id)"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm"
                >
                    ← К матчу
                </Link>
            </div>
        </template>

        <Head :title="`Редактирование матча ${matchTitle}`" />

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div v-if="status" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ status }}
                </div>
                <div v-if="form.errors.score" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    {{ form.errors.score }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-8">
                            <!-- Верх: дата, время, стадион -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="date" class="block text-sm font-medium text-gray-700">
                                        Дата
                                    </label>
                                    <input
                                        id="date"
                                        v-model="form.date"
                                        type="date"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                    <div v-if="form.errors.start_time" class="text-red-500 text-sm mt-1">
                                        {{ form.errors.start_time }}
                                    </div>
                                </div>
                                <div>
                                    <label for="time" class="block text-sm font-medium text-gray-700">
                                        Время
                                    </label>
                                    <input
                                        id="time"
                                        v-model="form.time"
                                        type="time"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>
                                <div>
                                    <label for="venue" class="block text-sm font-medium text-gray-700">
                                        Стадион
                                    </label>
                                    <input
                                        id="venue"
                                        v-model="form.venue"
                                        type="text"
                                        placeholder="Название стадиона"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                    <div v-if="form.errors.venue" class="text-red-500 text-sm mt-1">
                                        {{ form.errors.venue }}
                                    </div>
                                </div>
                            </div>

                            <!-- Команды и счёт между ними -->
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div class="min-w-0 w-full flex-1 text-center sm:text-right text-lg font-medium text-gray-900 truncate">
                                    {{ game.home_team?.name || '?' }}
                                </div>

                                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                                    <!-- Счёт хозяев -->
                                    <div class="flex items-center">
                                        <button
                                            type="button"
                                            aria-label="Убавить голы хозяев"
                                            class="flex h-9 w-9 items-center justify-center rounded-l-md border border-gray-300 bg-white text-lg font-semibold text-gray-700 hover:bg-gray-50 active:bg-gray-100 select-none"
                                            @click="changeScore('home_score', -1)"
                                        >
                                            −
                                        </button>
                                        <input
                                            v-model.number="form.home_score"
                                            type="number"
                                            min="0"
                                            inputmode="numeric"
                                            aria-label="Голы хозяев"
                                            class="no-spin h-9 w-14 border-y border-gray-300 text-center font-semibold focus:border-blue-500 focus:ring-blue-500"
                                        />
                                        <button
                                            type="button"
                                            aria-label="Добавить гол хозяев"
                                            class="flex h-9 w-9 items-center justify-center rounded-r-md border border-gray-300 bg-white text-lg font-semibold text-gray-700 hover:bg-gray-50 active:bg-gray-100 select-none"
                                            @click="changeScore('home_score', 1)"
                                        >
                                            +
                                        </button>
                                    </div>

                                    <span class="text-2xl font-bold text-gray-400">:</span>

                                    <!-- Счёт гостей -->
                                    <div class="flex items-center">
                                        <button
                                            type="button"
                                            aria-label="Убавить голы гостей"
                                            class="flex h-9 w-9 items-center justify-center rounded-l-md border border-gray-300 bg-white text-lg font-semibold text-gray-700 hover:bg-gray-50 active:bg-gray-100 select-none"
                                            @click="changeScore('away_score', -1)"
                                        >
                                            −
                                        </button>
                                        <input
                                            v-model.number="form.away_score"
                                            type="number"
                                            min="0"
                                            inputmode="numeric"
                                            aria-label="Голы гостей"
                                            class="no-spin h-9 w-14 border-y border-gray-300 text-center font-semibold focus:border-blue-500 focus:ring-blue-500"
                                        />
                                        <button
                                            type="button"
                                            aria-label="Добавить гол гостей"
                                            class="flex h-9 w-9 items-center justify-center rounded-r-md border border-gray-300 bg-white text-lg font-semibold text-gray-700 hover:bg-gray-50 active:bg-gray-100 select-none"
                                            @click="changeScore('away_score', 1)"
                                        >
                                            +
                                        </button>
                                    </div>
                                </div>

                                <div class="min-w-0 w-full flex-1 text-center sm:text-left text-lg font-medium text-gray-900 truncate">
                                    {{ game.away_team?.name || '?' }}
                                </div>
                            </div>
                            <div v-if="form.errors.home_score || form.errors.away_score" class="text-red-500 text-sm text-center -mt-4">
                                {{ form.errors.home_score || form.errors.away_score }}
                            </div>

                            <!-- Статус матча -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Статус матча
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <button
                                        v-for="option in statuses"
                                        :key="option.value"
                                        type="button"
                                        class="px-4 py-2 rounded-md border text-sm font-medium transition"
                                        :class="form.status === option.value
                                            ? 'bg-blue-600 border-blue-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'"
                                        @click="form.status = option.value"
                                    >
                                        {{ option.label }}
                                    </button>
                                </div>
                                <div v-if="form.errors.status" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.status }}
                                </div>
                            </div>

                            <!-- Кнопки -->
                            <div class="flex items-center justify-end space-x-3">
                                <Link
                                    :href="route('games.show', game.id)"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Отмена
                                </Link>
                                <button
                                    type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import { computed } from 'vue';
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { Head, Link, useForm } from '@inertiajs/vue3';

    const props = defineProps({
        game: {
            type: Object,
            required: true,
        },
        returnTo: {
            type: String,
            default: null,
        },
        status: {
            type: String,
            default: null,
        },
    });

    // Кнопки переключения статуса матча
    const statuses = [
        { value: 'scheduled', label: 'Не начался' },
        { value: 'in_progress', label: 'Играется' },
        { value: 'completed', label: 'Завершён' },
        { value: 'technical_defeat', label: 'Тех.поражение' },
    ];

    const matchTitle = computed(() => {
        const home = props.game.home_team?.name;
        const away = props.game.away_team?.name;

        return home && away ? `${home} — ${away}` : 'Матч';
    });

    // Турнир · тур
    const metaLine = computed(() => [
        props.game.round?.stage?.season?.tournament?.name,
        props.game.round?.name,
    ].filter(Boolean).join(' · '));

    // Сервер отдаёт start_time в UTC (ISO 8601 c "Z").
    // Делим на локальные для браузера дату и время
    const toLocalParts = (dateString) => {
        if (!dateString) return { date: '', time: '' };

        const date = new Date(dateString);
        if (Number.isNaN(date.getTime())) return { date: '', time: '' };

        const pad = (n) => String(n).padStart(2, '0');
        return {
            date: `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`,
            time: `${pad(date.getHours())}:${pad(date.getMinutes())}`,
        };
    };

    const initial = toLocalParts(props.game.start_time);

    const form = useForm({
        date: initial.date,
        time: initial.time,
        venue: props.game.venue || '',
        home_score: props.game.home_score ?? 0,
        away_score: props.game.away_score ?? 0,
        status: props.game.status || 'scheduled',
    });

    // Счёт — целое число не меньше нуля
    const normalizeScore = (value) => {
        if (value === '' || value === null || value === undefined) return 0;

        const score = parseInt(value, 10);
        return Number.isNaN(score) || score < 0 ? 0 : score;
    };

    // Кнопки + и − у поля счёта
    const changeScore = (field, delta) => {
        form[field] = Math.max(0, normalizeScore(form[field]) + delta);
    };

    // Собираем start_time из даты и времени (локальное время приложения)
    const buildStartTime = (date, time) => {
        if (!date) return null;

        return `${date}T${time || '00:00'}`;
    };

    const submit = () => {
        form.home_score = normalizeScore(form.home_score);
        form.away_score = normalizeScore(form.away_score);

        form
            .transform((data) => ({
                start_time: buildStartTime(data.date, data.time),
                venue: data.venue || null,
                home_score: data.home_score,
                away_score: data.away_score,
                status: data.status,
                return_to: props.returnTo,
            }))
            .put(route('games.update', props.game.id));
    };
</script>

<style scoped>
    /* Убираем стандартные стрелки number-инпута — вместо них кнопки + и − */
    .no-spin::-webkit-outer-spin-button,
    .no-spin::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .no-spin {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>
