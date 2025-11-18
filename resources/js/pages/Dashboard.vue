<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/dashboard/posts';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    posts: {
        data: Array<{
            id: number;
            title: string;
            excerpt: string;
            image_url: string;
            is_published: boolean;
            created_at: string;
            updated_at: string;
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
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
];
</script>

<template>
    <Head title="Управление блогом" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-2xl font-semibold leading-snug">Записи блога</p>
                    <p class="text-sm text-muted-foreground">
                        Все записи управляются в админке. Пагинация по 10 строк.
                    </p>
                </div>
                <Link
                    :href="postsRoutes.create().url"
                    class="inline-flex items-center justify-center rounded-full border border-input bg-white px-5 py-2 text-sm font-medium text-foreground shadow-sm transition hover:bg-slate-50 dark:border-sidebar-border dark:bg-slate-900 dark:text-white"
                >
                    Добавить запись
                </Link>
            </div>

            <div class="overflow-hidden rounded-lg border border-sidebar-border/70 bg-card shadow-sm">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">ID</th>
                            <th class="px-4 py-3 text-left font-semibold">Миниатюра / Название</th>
                            <th class="px-4 py-3 text-left font-semibold">Опубликовано</th>
                            <th class="px-4 py-3 text-left font-semibold">Дата изменения</th>
                            <th class="px-4 py-3 text-left font-semibold">Дата создания</th>
                            <th class="px-4 py-3 text-left font-semibold">Операции</th>
                        </tr>
                    </thead>
                    <tbody class="bg-background text-sm text-foreground">
                        <tr
                            v-if="!props.posts.data.length"
                            class="border-b text-center"
                        >
                            <td colspan="6" class="px-4 py-8 text-muted-foreground">
                                Нет записей. Создайте первую запись.
                            </td>
                        </tr>
                        <tr
                            v-for="post in props.posts.data"
                            :key="post.id"
                            class="border-b last:border-b-0 hover:bg-slate-50/80 dark:hover:bg-slate-900/70"
                        >
                            <td class="px-4 py-3 font-medium">{{ post.id }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img
                                        :src="post.image_url"
                                        alt="Миниатюра"
                                        class="h-12 w-20 rounded-lg object-cover"
                                    />
                                    <div>
                                        <p class="font-semibold">{{ post.title }}</p>
                                        <p class="text-xs text-muted-foreground leading-snug">
                                            {{ post.excerpt }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    :class="{
                                        'text-green-600': post.is_published,
                                        'text-rose-500': !post.is_published,
                                    }"
                                >
                                    {{ post.is_published ? 'Да' : 'Нет' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ post.updated_at }}
                            </td>
                            <td class="px-4 py-3">
                                {{ post.created_at }}
                            </td>
                            <td class="px-4 py-3 space-x-3 text-xs font-semibold">
                                <Link
                                    :href="postsRoutes.edit(post.id).url"
                                    class="text-blue-600 hover:text-blue-500"
                                >
                                    Редактировать
                                </Link>
                                <Link
                                    :href="postsRoutes.destroy(post.id).url"
                                    method="delete"
                                    class="text-rose-600 hover:text-rose-500"
                                >
                                    Удалить
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <nav class="flex flex-wrap items-center justify-end gap-2 text-xs" aria-label="Pagination">
                <template v-for="link in props.posts.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded-full border border-border px-3 py-1 text-center transition hover:bg-slate-100 dark:border-slate-700"
                        :class="{ 'border-foreground font-semibold': link.active }"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="rounded-full border border-transparent px-3 py-1 text-center text-muted-foreground"
                        v-html="link.label"
                    />
                </template>
            </nav>
        </div>
    </AppLayout>
</template>
