<script setup lang="ts">
import { Clock, Moon, Sun } from '@lucide/vue';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'auto', Icon: Clock, label: 'Auto (day and night)' },
    { value: 'light', Icon: Sun, label: 'Day' },
    { value: 'dark', Icon: Moon, label: 'Winter night' },
] as const;
</script>

<template>
    <div class="space-y-3">
        <div
            role="radiogroup"
            :aria-label="$t('Appearance')"
            class="inline-flex flex-wrap gap-1 rounded-xl bg-muted p-1"
        >
            <button
                v-for="{ value, Icon, label } in tabs"
                :key="value"
                type="button"
                role="radio"
                :aria-checked="appearance === value"
                @click="updateAppearance(value)"
                :class="[
                    'flex min-h-10 items-center rounded-lg px-3.5 py-1.5 transition-colors',
                    appearance === value
                        ? 'bg-card shadow-xs'
                        : 'text-muted-foreground hover:bg-card/60 hover:text-foreground',
                ]"
            >
                <component :is="Icon" class="-ml-1 h-4 w-4" />
                <span class="ml-1.5 text-sm">{{ $t(label) }}</span>
            </button>
        </div>
        <p class="text-sm text-muted-foreground">
            {{
                $t(
                    'Auto shows the winter night from 17:00 to 07:00 on your device clock.',
                )
            }}
        </p>
    </div>
</template>
