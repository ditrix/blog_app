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
        title: 'Создать запись',
    },
];
</script>

<template>
    <Head title="Новая запись" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 rounded-lg border border-sidebar-border/70 bg-card p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xl font-semibold">Создание статьи</p>
                    <p class="text-sm text-muted-foreground">
                        Заполните поля и загрузите изображение.
                    </p>
                </div>
                <Link
                    :href="dashboard().url"
                    class="text-sm font-medium text-blue-600 hover:text-blue-500"
                >
                    Вернуться в список
                </Link>
            </div>

            <Form
                :action="postsRoutes.store().url"
                method="post"
                enctype="multipart/form-data"
                v-slot="{ errors, processing }"
                class="space-y-6"
            >
                <div class="grid gap-4">
                    <div class="grid gap-2">
                        <Label for="title">Название статьи</Label>
                        <Input
                            id="title"
                            name="title"
                            required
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
                        />
                        <InputError :message="errors.excerpt" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="image">Изображение</Label>
                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept="image/*"
                            class="text-sm text-muted-foreground"
                        />
                        <InputError :message="errors.image" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="body">Основной текст (HTML)</Label>
                        <textarea
                            id="body"
                            name="body"
                            rows="8"
                            class="w-full rounded-lg border border-input px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none"
                        />
                        <InputError :message="errors.body" />
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-3 text-sm font-medium text-foreground">
                        <Checkbox id="is_published" name="is_published" value="1" />
                        <span>Опубликовано</span>
                    </label>

                    <Button type="submit" :disabled="processing">
                        {{ processing ? 'Сохраняем...' : 'Сохранить статью' }}
                    </Button>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>

