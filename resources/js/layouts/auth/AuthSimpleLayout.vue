<script setup lang="ts">
import FestiveHeader from '@/components/FestiveHeader.vue';
import WinterScene from '@/components/festive/WinterScene.vue';
import { Toaster } from '@/components/ui/sonner';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-svh flex-col bg-background">
        <FestiveHeader />
        <WinterScene class="flex-1" height="auto" :village="false" :snow="24">
            <div
                class="flex min-h-[calc(100svh-4.5rem)] items-start justify-center px-4 pt-14 pb-40 md:pt-20"
            >
                <div
                    class="w-full max-w-md rounded-3xl border bg-card p-6 shadow-xl md:p-8"
                >
                    <div class="mb-6 space-y-2 text-center">
                        <h1 class="text-3xl font-bold">
                            {{ $t(title ?? '') }}
                        </h1>
                        <p
                            v-if="description"
                            class="text-sm text-muted-foreground"
                        >
                            {{ $t(description) }}
                        </p>
                    </div>
                    <slot />
                </div>
            </div>
        </WinterScene>
        <Toaster />
    </div>
</template>
