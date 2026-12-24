<script setup>
    import { onMounted, ref } from 'vue';
    import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        // Даты, в которые есть матчи ('Y-m-d')
        matchDates: {
            type: Array,
            default: () => [],
        },
        selectedDate: {
            type: String,
            default: '',
        },
    });

    const containerRef = ref(null);

    // Парсим 'Y-m-d' как локальную дату (без сдвига таймзоны)
    const parseLocal = (dateString) => {
        const [y, m, d] = dateString.split('-').map(Number);
        return new Date(y, m - 1, d);
    };

    // Локальная дата сегодня
    const localToday = () => {
        const n = new Date();
        const pad = (v) => String(v).padStart(2, '0');
        return `${n.getFullYear()}-${pad(n.getMonth() + 1)}-${pad(n.getDate())}`;
    };

    // Смещение даты от сегодня: -1 вчера, 0 сегодня, 1 завтра
    const dayOffset = (dateString) => Math.round(
        (parseLocal(dateString) - parseLocal(localToday())) / 86400000
    );

    // Верхняя строка кнопки: на десктопе «Вчера/Сегодня/Завтра»,
    // у остальных дат и на мобильном — день недели
    const topLabel = (dateString) => {
        const offset = dayOffset(dateString);
        if (offset === -1) return 'Вчера';
        if (offset === 0) return 'Сегодня';
        if (offset === 1) return 'Завтра';

        return parseLocal(dateString).toLocaleDateString('ru-RU', { weekday: 'short' });
    };

    // Дата для мобильного: день и номер месяца («22.12»)
    const mobileDateLabel = (dateString) => {
        const d = parseLocal(dateString);
        return `${d.getDate()}.${String(d.getMonth() + 1).padStart(2, '0')}`;
    };

    // Нижняя строка для десктопа («22 дек.»)
    const bottomLabel = (dateString) => parseLocal(dateString)
        .toLocaleDateString('ru-RU', { day: 'numeric', month: 'short' });

    // При открытии прокручиваем к выбранной дате,
    // чтобы она была по центру видимой области
    const scrollToSelected = () => {
        const container = containerRef.value;
        if (!container) return;

        const target = container.querySelector('[data-selected="true"]');
        if (target) {
            target.scrollIntoView({ inline: 'center', block: 'nearest' });
        }
    };

    onMounted(scrollToSelected);
</script>

<template>
    <!-- Календарь дат с матчами: под верхним меню, только на главной -->
    <div class="h-12 bg-white border-b border-gray-100">
        <div
            ref="containerRef"
            class="h-full overflow-x-auto mx-auto max-w-[736px] calendar-scroll"
        >
            <div class="flex h-full w-max gap-2 px-2 py-1">
                <Link
                    v-for="date in matchDates"
                    :key="date"
                    :href="route('home', { date })"
                    :data-selected="date === selectedDate ? 'true' : null"
                    class="flex w-11 sm:w-24 shrink-0 flex-col items-center justify-center rounded-lg transition"
                    :class="date === selectedDate
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-700 hover:bg-gray-100'"
                >
                    <!-- Верхняя строка -->
                    <span class="text-sm font-semibold leading-4">
                        {{ topLabel(date) }}
                    </span>
                    <!-- Нижняя строка: на десктопе дата, на мобильном день месяца -->
                    <span class="hidden sm:block text-xs leading-4" :class="date === selectedDate ? 'text-blue-100' : 'text-gray-500'">
                        {{ bottomLabel(date) }}
                    </span>
                    <span class="sm:hidden text-xs leading-4" :class="date === selectedDate ? 'text-blue-100' : 'text-gray-500'">
                        {{ mobileDateLabel(date) }}
                    </span>
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
    /* Прячем горизонтальный скроллбар — прокрутка пальцем/колесом */
    .calendar-scroll {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .calendar-scroll::-webkit-scrollbar {
        display: none;
    }
</style>
