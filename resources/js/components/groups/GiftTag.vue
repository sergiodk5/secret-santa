<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { InertiaLinkProps } from '@inertiajs/vue3';

defineProps<{
    href: NonNullable<InertiaLinkProps['href']>;
}>();
</script>

<template>
    <Link
        :href="href"
        class="group/tag relative block hover-swing pl-6 text-foreground focus-visible:outline-none"
    >
        <svg
            class="absolute top-1/2 left-0 -mt-10"
            width="40"
            height="60"
            viewBox="0 0 40 60"
            aria-hidden="true"
        >
            <path
                d="M40 40 C20 38 10 20 4 2"
                style="fill: none; stroke: var(--gold); stroke-width: 2.5"
            />
        </svg>
        <div
            class="relative rounded-r-2xl bg-card py-5 pr-6 pl-[4.5rem] shadow-[inset_0_0_0_1px_var(--border)] transition-shadow group-hover/tag:shadow-[inset_0_0_0_1px_var(--gold),0_12px_30px_-12px_rgb(0_0_0/0.25)] group-focus-visible/tag:shadow-[inset_0_0_0_3px_var(--ring)]"
            style="
                clip-path: polygon(44px 0, 100% 0, 100% 100%, 44px 100%, 0 50%);
            "
        >
            <span
                class="absolute top-1/2 left-6 -mt-[7px] size-3.5 rounded-full bg-background shadow-[inset_0_0_0_2px_var(--gold)]"
                aria-hidden="true"
            />
            <slot />
        </div>
    </Link>
</template>
