<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/dashboard/posts';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    post: {
        id: number;
        title: string;
        excerpt: string;
        body: string;
        image_url: string;
        is_published: boolean;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Блог',
        href: dashboard().url,
    },
    {
        title: 'Редактировать запись',
    },
];
</script>

<template>
    <Head title="Редактировать запись" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 rounded-lg border border-sidebar-border/70 bg-card p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xl font-semibold">Редактирование</p>
                    <p class="text-sm text-muted-foreground">
                        Обновите текст и загрузите новое изображение при необходимости.
                    </p>
                </div>
                <Link
                    :href="dashboard().url"
                    class="text-sm font-medium text-blue-600 hover:text-blue-500"
                >
                    Вернуться назад
                </Link>
            </div>

            <Form
                :action="postsRoutes.update(props.post.id).url"
                method="post"
                enctype="multipart/form-data"
                v-slot="{ errors, processing }"
                class="space-y-6"
            >
                <input type="hidden" name="_method" value="PUT" />

                <div class="grid gap-4">
                    <div class="grid gap-2">
                        <Label for="title">Название статьи</Label>
                        <Input
                            id="title"
                            name="title"
                            required
                            :default-value="props.post.title"
                            autocomplete="off"
                        />
                        <InputError :message="errors.title" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="excerpt">Вводный текст</Label>
                        <textarea
                            id="excerpt"
                            name="excerpt"
                            rows="3"
                            class="w-full rounded-lg border border-input px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none"
                        >{{ props.post.excerpt }}</textarea>
                        <InputError :message="errors.excerpt" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="image">Изображение</Label>
                        <div class="flex flex-col gap-2">
                            <img
                                :src="props.post.image_url"
                                alt="Текущее изображение"
                                class="h-32 w-full rounded-lg object-cover"
                            />
                            <input
                                id="image"
                                name="image"
                                type="file"
                                accept="image/*"
                                class="text-sm text-muted-foreground"
                            />
                        </div>
                        <InputError :message="errors.image" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="body">Основной текст</Label>
                        <textarea
                            id="body"
                            name="body"
                            rows="8"
                            class="w-full rounded-lg border border-input px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none"
                        >{{ props.post.body }}</textarea>
                        <InputError :message="errors.body" />
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-3 text-sm font-medium text-foreground">
                        <Checkbox
                            id="is_published"
                            name="is_published"
                            value="1"
                            :checked="props.post.is_published"
                        />
                        <span>Опубликовано</span>
                    </label>

                    <Button type="submit" :disabled="processing">
                        {{ processing ? 'Сохраняем...' : 'Сохранить изменения' }}
                    </Button>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>

