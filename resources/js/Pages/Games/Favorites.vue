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

                    <!-- Заглушка -->
                    <div class="p-6 flex-1 flex flex-col items-center justify-center text-center">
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
                        <p class="text-sm text-gray-400 mt-1">Раздел пока пуст</p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { Head } from '@inertiajs/vue3';
</script>
