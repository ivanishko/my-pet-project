<template>
    <GuestLayout>
        <Head :title="'Записи'" />

        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Записи
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <!-- Кнопка создания поста -->
                        <button
                                v-if="$page.props.auth.user"
                                @click="openCreateModal"
                                class="mb-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Создать запись
                        </button>

                        <div v-if="posts.length > 0">
                            <PostList :posts="posts" @edit="openEditModal" @delete="openDeleteModal" />
                        </div>
                        <div v-else class="p-4 text-gray-500">
                            Постов нет
                        </div>

                        <!-- Модальное окно для создания/редактирования -->
                        <PostModal
                                :show="showPostModal"
                                :post="currentPost"
                                @saved="closePostModal"
                                @close="closePostModal"
                        />

                        <!-- Модальное окно подтверждения удаления -->
                        <ConfirmationModal
                                :show="showDeleteConfirmation"
                                @confirmed="confirmDelete"
                                @close="closeDeleteConfirmation"
                        >
                            Вы действительно хотите удалить пост?
                        </ConfirmationModal>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
    import PostList from '@/Components/PostList.vue';
    import PostModal from '@/Components/PostModal.vue';
    import ConfirmationModal from '@/Components/ConfirmationModal.vue';
    import { ref, computed } from 'vue';
    import { Head, router } from '@inertiajs/vue3';
    import GuestLayout from '@/Layouts/GuestLayout.vue';

    // Посты приходят вместе со страницей (PostController::index) —
    // отдельная загрузка через router.get на mount больше не нужна.
    // computed следит за пропом: после сохранения/удаления сервер делает
    // Redirect::back(), Inertia перерисовывает страницу, и список
    // обновляется сам — вручную ничего перечитывать не нужно.
    const props = defineProps({
        posts: {
            type: Array,
            default: () => [],
        },
    });

    const posts = computed(() => props.posts ?? []);

    // Состояние модальных окон
    const showPostModal = ref(false);
    const showDeleteConfirmation = ref(false);

    // Текущий пост: null — создание, объект — редактирование
    const currentPost = ref(null);
    const postToDeleteId = ref(null);

    const openCreateModal = () => {
        currentPost.value = null;
        showPostModal.value = true;
    };

    const openEditModal = (post) => {
        currentPost.value = { ...post };
        showPostModal.value = true;
    };

    const openDeleteModal = (post) => {
        postToDeleteId.value = post.id;
        showDeleteConfirmation.value = true;
    };

    const closePostModal = () => {
        showPostModal.value = false;
        currentPost.value = null;
    };

    const closeDeleteConfirmation = () => {
        showDeleteConfirmation.value = false;
        postToDeleteId.value = null;
    };

    // Удаление через Inertia: сервер возвращает Redirect::back(),
    // список обновляется сам, ничего локально перечитывать не нужно
    const confirmDelete = () => {
        router.delete(`/posts/${postToDeleteId.value}`, {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => closeDeleteConfirmation(),
        });
    };
</script>
