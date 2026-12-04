<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import FestiveHeader from '@/components/FestiveHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);
</script>

<template>
    <div class="flex min-h-screen w-full flex-col bg-background">
        <a
            href="#main"
            class="sr-only z-50 rounded-md bg-background px-4 py-2 focus:not-sr-only focus:absolute focus:top-2 focus:left-2"
        >
            {{ $t('Skip to content') }}
        </a>
        <FestiveHeader />
        <div
            v-if="breadcrumbs.length > 1"
            class="mx-auto w-full max-w-6xl px-4 pt-10 md:px-6"
        >
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
        </div>
        <main id="main" class="flex w-full flex-1 flex-col">
            <slot />
        </main>
        <Toaster />
    </div>
</template>
