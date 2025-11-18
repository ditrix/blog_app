<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { index as blogIndex } from '@/routes/blog';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    post: {
        title: string;
        excerpt: string;
        body: string;
        image_url: string;
    };
    previous: { title: string; url: string } | null;
    next: { title: string; url: string } | null;
    index_url: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Блог',
        href: blogIndex().url,
    },
    {
        title: props.post.title,
    },
];
</script>

<template>
    <Head :title="props.post.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <article class="space-y-6 rounded-2xl border border-border bg-card p-6 shadow-sm">
            <header class="space-y-2">
                <p class="text-sm font-semibold uppercase tracking-wide text-muted-foreground">
                    {{ props.post.title }}
                </p>
                <h1 class="text-3xl font-bold leading-tight">
                    {{ props.post.title }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    {{ props.post.excerpt }}
                </p>
            </header>

            <img
                :src="props.post.image_url"
                alt=""
                class="w-full rounded-3xl object-cover"
            />

            <section class="space-y-4 text-sm leading-relaxed text-foreground dark:text-slate-200">
                <div v-html="props.post.body"></div>
            </section>

            <footer class="flex flex-wrap items-center gap-3">
                <Link
                    :href="props.index_url"
                    class="rounded-full border border-border px-4 py-2 text-sm font-semibold transition hover:border-foreground"
                >
                    Список
                </Link>
                <Link
                    v-if="props.previous"
                    :href="props.previous.url"
                    class="rounded-full border border-border px-4 py-2 text-sm font-semibold transition hover:border-foreground"
                >
                    ← {{ props.previous.title }}
                </Link>
                <Link
                    v-if="props.next"
                    :href="props.next.url"
                    class="rounded-full border border-border px-4 py-2 text-sm font-semibold transition hover:border-foreground"
                >
                    {{ props.next.title }} →
                </Link>
            </footer>
        </article>
    </AppLayout>
</template>

