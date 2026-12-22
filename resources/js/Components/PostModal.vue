<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ isEdit ? 'Редактирование записи' : 'Новая запись' }}
            </h2>

            <div class="mt-4">
                <InputLabel for="title" value="Заголовок" />
                <TextInput
                        id="title"
                        v-model="form.title"
                        type="text"
                        class="mt-1 block w-full"
                />
                <InputError :message="form.errors.title" class="mt-2" />
            </div>

            <div class="mt-4">
                <InputLabel for="content" value="Содержание" />
                <textarea
                        id="content"
                        v-model="form.content"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        rows="4"
                ></textarea>
                <InputError :message="form.errors.content" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <SecondaryButton @click="$emit('close')">
                    Отмена
                </SecondaryButton>
                <PrimaryButton class="ml-3" :disabled="form.processing" @click="submit">
                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                </PrimaryButton>
            </div>
        </div>
    </Modal>
</template>

<script setup>
    import Modal from '@/Components/Modal.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import TextInput from '@/Components/TextInput.vue';
    import InputError from '@/Components/InputError.vue';
    import SecondaryButton from '@/Components/SecondaryButton.vue';
    import PrimaryButton from '@/Components/PrimaryButton.vue';
    import { computed, watch } from 'vue';
    import { useForm } from '@inertiajs/vue3';

    // Контракт пропсов:
    //   show — видимость модалки (передаётся напрямую в <Modal>)
    //   post — null для создания, объект поста для редактирования
    const props = defineProps({
        show: {
            type: Boolean,
            default: false,
        },
        post: {
            type: Object,
            default: null,
        },
    });

    const emit = defineEmits(['close', 'saved']);

    const isEdit = computed(() => !!props.post?.id);

    const form = useForm({
        title: props.post?.title ?? '',
        content: props.post?.content ?? '',
    });

    // При каждом открытии синхронизируем поля с целевым постом —
    // иначе после предыдущего редактирования в полях останется старый текст
    watch(
        () => props.show,
        (open) => {
            if (open) {
                form.title = props.post?.title ?? '';
                form.content = props.post?.content ?? '';
                form.clearErrors();
            }
        }
    );

    const submit = () => {
        // Лёгкая клиентская проверка, чтобы не гонять пустую форму на сервер
        if (!form.title.trim()) {
            form.setError('title', 'Заголовок обязателен');
        }

        if (!form.content.trim()) {
            form.setError('content', 'Содержание обязательно');
        }

        if (form.hasErrors) {
            return;
        }

        if (isEdit.value) {
            form.put(`/posts/${props.post.id}`, {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => emit('saved'),
            });
        } else {
            form.post('/posts', {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => emit('saved'),
            });
        }
    };
</script>
