<template>
    <GuestLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Редактирование федерации: {{ federation.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Название -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Название *
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    required
                                />
                                <div v-if="errors.name" class="text-red-500 text-sm mt-1">
                                    {{ errors.name }}
                                </div>
                            </div>

                            <!-- Описание -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">
                                    Описание
                                </label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="4"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                            </div>

                            <!-- Логотип -->
                            <div>
                                <label for="logo" class="block text-sm font-medium text-gray-700">
                                    Логотип
                                </label>
                                <div v-if="form.currentLogo" class="mb-2">
                                    <img :src="`/storage/${form.currentLogo}`" alt="Current logo" class="w-32 h-32 object-cover rounded" />
                                    <p class="text-sm text-gray-500">Текущий логотип</p>
                                </div>
                                <input
                                    id="logo"
                                    type="file"
                                    @change="handleFileUpload"
                                    accept="image/*"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                />
                                <div v-if="form.logoPreview" class="mt-2">
                                    <img :src="form.logoPreview" alt="Preview" class="w-32 h-32 object-cover rounded" />
                                    <p class="text-sm text-gray-500">Новый логотип</p>
                                </div>
                                <div v-if="errors.logo" class="text-red-500 text-sm mt-1">
                                    {{ errors.logo }}
                                </div>
                            </div>

                            <!-- Сайт -->
                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700">
                                    Веб-сайт
                                </label>
                                <input
                                    id="website"
                                    v-model="form.website"
                                    type="url"
                                    placeholder="https://example.com"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                />
                                <div v-if="errors.website" class="text-red-500 text-sm mt-1">
                                    {{ errors.website }}
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="info@example.com"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                />
                                <div v-if="errors.email" class="text-red-500 text-sm mt-1">
                                    {{ errors.email }}
                                </div>
                            </div>

                            <!-- Телефон -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">
                                    Телефон
                                </label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="+7 (999) 123-45-67"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                />
                                <div v-if="errors.phone" class="text-red-500 text-sm mt-1">
                                    {{ errors.phone }}
                                </div>
                            </div>

                            <!-- Кнопки -->
                            <div class="flex items-center justify-end space-x-3">
                                <Link
                                    :href="route('federations.index')"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Отмена
                                </Link>
                                <button
                                    type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? 'Сохранение...' : 'Обновить' }}
                                </button>
                            </div>
                        </form>

                        <!-- Удаление федерации -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">
                                        Удаление федерации
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Федерацию, у которой есть турниры, удалить нельзя
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    @click="showDeleteConfirmation = true"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Удалить федерацию
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Модальное окно подтверждения удаления федерации -->
        <ConfirmationModal
            :show="showDeleteConfirmation"
            @confirmed="deleteFederation"
            @close="showDeleteConfirmation = false"
        >
            <template #title>
                Удаление федерации
            </template>
            <p>Вы действительно хотите удалить федерацию <strong>"{{ federation.name }}"</strong>?</p>
            <p class="text-red-500 text-sm mt-2">Это действие нельзя отменить.</p>
        </ConfirmationModal>
    </GuestLayout>
</template>

<script setup>
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import ConfirmationModal from '@/Components/ConfirmationModal.vue';
    import { Link, router, useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';

    const props = defineProps({
        federation: {
            type: Object,
            required: true
        }
    });

    const form = useForm({
        name: props.federation.name,
        description: props.federation.description || '',
        currentLogo: props.federation.logo || null,
        logo: null,
        logoPreview: null,
        website: props.federation.website || '',
        email: props.federation.email || '',
        phone: props.federation.phone || '',
    });

    const errors = ref({});

    // Удаление федерации
    const showDeleteConfirmation = ref(false);

    const deleteFederation = () => {
        router.delete(route('federations.destroy', props.federation.id), {
            onSuccess: () => {
                showDeleteConfirmation.value = false;
            },
        });
    };

    const handleFileUpload = (event) => {
        const file = event.target.files[0];
        if (file) {
            form.logo = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                form.logoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    };

    const submit = () => {
        console.log('form', form);
        form.put(route('federations.update', props.federation.id), {
            onError: (error) => {
                errors.value = error;
            },
            onSuccess: () => {
                form.reset('logo', 'logoPreview');
            },
        });
    };
</script>
