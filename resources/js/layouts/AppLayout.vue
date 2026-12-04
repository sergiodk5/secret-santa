<script setup lang="ts">
import FestiveLayout from '@/layouts/app/FestiveLayout.vue';
import type { BreadcrumbItem } from '@/types';

const { breadcrumbs = [] } = defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>();
</script>

<template>
    <FestiveLayout :breadcrumbs="breadcrumbs">
        <slot />
    </FestiveLayout>
</template>
