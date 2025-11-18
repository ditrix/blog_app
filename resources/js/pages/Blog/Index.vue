<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { index as blogIndex, show as blogShow } from '@/routes/blog';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    posts: {
        data: Array<{
            id: number;
            title: string;
            excerpt: string;
            image_url: string;
            slug: string;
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
        title: 'Блог',
    },
];
</script>

<template>
    <Head title="Блог" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-8">
            <div class="space-y-3">
                <p class="text-sm font-semibold uppercase tracking-wide text-muted-foreground">
                    Список статей
                </p>
                <h1 class="text-3xl font-bold leading-tight sm:text-4xl">
                    Все публикации
                </h1>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <article
                    v-for="post in props.posts.data"
                    :key="post.id"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-border bg-card transition hover:border-slate-400"
                >
                    <Link :href="blogShow(post.slug).url" class="block">
                        <img
                            :src="post.image_url"
                            alt=""
                            class="h-52 w-full object-cover transition duration-300 group-hover:scale-105"
                        />
                    </Link>
                    <div class="flex flex-1 flex-col gap-4 p-6">
                        <Link :href="blogShow(post.slug).url">
                            <h2 class="text-2xl font-semibold leading-snug text-foreground">
                                {{ post.title }}
                            </h2>
                        </Link>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            {{ post.excerpt }}
                        </p>
                        <div class="mt-auto flex items-center justify-between">
                            <Link
                                :href="blogShow(post.slug).url"
                                class="text-sm font-semibold text-blue-600 transition hover:text-blue-500"
                            >
                                Читать статью →
                            </Link>
                            <span class="text-xs uppercase tracking-wide text-muted-foreground">
                                § {{ post.slug }}
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <nav class="flex flex-wrap items-center justify-end gap-2 text-xs" aria-label="Pagination">
                <template v-for="link in props.posts.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded-full border border-border px-3 py-1 text-center transition hover:bg-slate-100"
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

