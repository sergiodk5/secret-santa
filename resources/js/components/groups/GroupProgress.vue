<script setup lang="ts">
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import type { GroupStatus } from '@/types';

const props = defineProps<{
    status: GroupStatus;
}>();

const labels = ['Invite', 'Wishlists', 'Draw', 'Reveal'];

const currentIndex = computed(
    () => ({ open: 1, drawn: 2, revealed: 3 })[props.status],
);

const steps = computed(() =>
    labels.map((label, index) => {
        const done =
            index < currentIndex.value ||
            (props.status === 'revealed' && index === 3);

        return {
            label,
            done,
            current: index === currentIndex.value && !done,
        };
    }),
);
</script>

<template>
    <ol
        :aria-label="$t('Progress')"
        class="grid grid-cols-2 gap-2 sm:grid-cols-4"
    >
        <li
            v-for="(step, index) in steps"
            :key="step.label"
            class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 text-sm font-semibold"
            :class="[
                step.current ? 'border-gold bg-card' : 'border-border',
                step.done || step.current ? '' : 'text-muted-foreground',
            ]"
            :aria-current="step.current ? 'step' : undefined"
        >
            <span
                class="grid size-7 shrink-0 place-items-center rounded-full text-xs"
                :class="
                    step.done
                        ? 'bg-pine text-pine-foreground'
                        : step.current
                          ? 'bg-primary text-primary-foreground'
                          : 'bg-muted text-muted-foreground'
                "
            >
                <Check v-if="step.done" class="size-4" />
                <template v-else>{{ index + 1 }}</template>
            </span>
            {{ $t(step.label) }}
        </li>
    </ol>
</template>
