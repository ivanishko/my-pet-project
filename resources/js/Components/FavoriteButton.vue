<script setup>
    import { computed, ref } from 'vue';
    import { isFavorite, toggleFavorite } from '@/composables/useFavorites';
    import ConfirmationModal from '@/Components/ConfirmationModal.vue';

    const props = defineProps({
        gameId: {
            type: [Number, String],
            required: true,
        },
    });

    const favorite = computed(() => isFavorite(props.gameId));
    const showConfirm = ref(false);

    const label = computed(() => (
        favorite.value ? 'Убрать из избранного' : 'Добавить в избранное'
    ));

    const handleClick = () => {
        if (favorite.value) {
            // Удаление из избранного — только после подтверждения
            showConfirm.value = true;
        } else {
            toggleFavorite(props.gameId);
        }
    };

    const confirmRemove = () => {
        toggleFavorite(props.gameId);
    };
</script>

<template>
    <button
        type="button"
        class="shrink-0 inline-flex items-center justify-center rounded-full p-1 -m-1 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400"
        :class="favorite ? 'text-yellow-400 hover:text-yellow-500' : 'text-gray-300 hover:text-yellow-400'"
        :aria-pressed="favorite"
        :aria-label="label"
        :title="label"
        @click="handleClick"
    >
        <!-- Наполненная жёлтая звезда -->
        <svg
            v-if="favorite"
            class="h-5 w-5"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="currentColor"
            aria-hidden="true"
        >
            <path
                fill-rule="evenodd"
                d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"
                clip-rule="evenodd"
            />
        </svg>

        <!-- Контурная звезда -->
        <svg
            v-else
            class="h-5 w-5"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            aria-hidden="true"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.563.563 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.563.563 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"
            />
        </svg>
    </button>

    <ConfirmationModal
        v-if="showConfirm"
        :show="showConfirm"
        @confirmed="confirmRemove"
        @close="showConfirm = false"
    >
        <template #title>
            Удаление из избранного
        </template>
        <p>Убрать матч из избранного?</p>
        <template #cancel-button>
            Отмена
        </template>
        <template #confirm-button>
            Убрать
        </template>
    </ConfirmationModal>
</template>
