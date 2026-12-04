<script setup lang="ts">
import { Check, Clock, Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/composables/useAppearance';
import type { Appearance } from '@/types';

const { appearance, resolvedAppearance, updateAppearance } = useAppearance();

const options: { value: Appearance; label: string; icon: typeof Sun }[] = [
    { value: 'auto', label: 'Auto (day and night)', icon: Clock },
    { value: 'light', label: 'Day', icon: Sun },
    { value: 'dark', label: 'Winter night', icon: Moon },
];

const triggerIcon = computed(() =>
    resolvedAppearance.value === 'dark' ? Moon : Sun,
);
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="ghost"
                size="icon"
                class="size-10 rounded-full border border-white/50 text-white hover:bg-white/15 hover:text-white"
                :aria-label="$t('Appearance')"
            >
                <component :is="triggerIcon" class="size-5" />
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-56">
            <DropdownMenuItem
                v-for="option in options"
                :key="option.value"
                class="cursor-pointer"
                @select="updateAppearance(option.value)"
            >
                <component :is="option.icon" class="mr-2 size-4" />
                <span class="flex-1">{{ $t(option.label) }}</span>
                <Check v-if="appearance === option.value" class="size-4" />
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
