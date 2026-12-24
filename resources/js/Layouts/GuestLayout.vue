<script setup>
    import MainNav from '@/Components/MainNav.vue';
    import MobileBottomNav from '@/Components/MobileBottomNav.vue';
    import { Head } from '@inertiajs/vue3';

    defineProps({
        title: {
            type: String,
            default: 'Главная'
        }
    });
</script>

<template>
    <Head :title="title" />
    <div>
        <div class="min-h-screen bg-gray-100 flex flex-col">
            <!-- Единое меню для всех страниц -->
            <MainNav />

            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1">
                <slot />
            </main>

            <!-- Нижнее меню для мобильных -->
            <MobileBottomNav />
        </div>
    </div>
</template>
