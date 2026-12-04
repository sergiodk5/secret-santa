<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Gift, RotateCw } from '@lucide/vue';
import { computed } from 'vue';
import CocoaBreak from '@/components/errors/CocoaBreak.vue';
import EmptyGift from '@/components/errors/EmptyGift.vue';
import LockedGift from '@/components/errors/LockedGift.vue';
import TangledLights from '@/components/errors/TangledLights.vue';
import Snowfall from '@/components/festive/Snowfall.vue';
import { Button } from '@/components/ui/button';
import { home } from '@/routes';
import { index as groupsIndex } from '@/routes/groups';

const props = defineProps<{
    status: 403 | 404 | 500 | 503;
}>();

const page = usePage();
const isLoggedIn = computed(() => page.props.auth.user !== null);

const content = {
    404: {
        illustration: EmptyGift,
        eyebrow: 'Page not found',
        title: 'We unwrapped this page and found… nothing.',
        text: "Not even socks. The elves swear they didn't eat it.",
    },
    403: {
        illustration: LockedGift,
        eyebrow: 'Not allowed',
        title: "Hands off! This present isn't yours.",
        text: "Only its owner can unwrap it. We won't tell Santa you peeked.",
    },
    500: {
        illustration: TangledLights,
        eyebrow: 'Something broke',
        title: 'Our elves tripped over the cables.',
        text: "Something went wrong on our side. They're untangling it, so please try again in a moment.",
    },
    503: {
        illustration: CocoaBreak,
        eyebrow: 'Back soon',
        title: 'The elves are on a cocoa break.',
        text: "We're doing a little maintenance. Back in a few minutes!",
    },
} as const;

const current = computed(() => content[props.status] ?? content[404]);
const canRetry = computed(() => props.status === 500 || props.status === 503);

function goBack(): void {
    window.history.back();
}

function retry(): void {
    window.location.reload();
}
</script>

<template>
    <Head :title="$t(current.eyebrow)" />

    <section
        aria-labelledby="error-title"
        class="relative flex flex-1 flex-col items-center overflow-hidden px-4 pt-14 pb-20 text-center"
    >
        <Snowfall :count="28" :distance="700" />

        <p
            class="font-display text-[7rem] leading-none font-bold text-transparent motion-safe:animate-[float-number_4s_ease-in-out_infinite] md:text-[9rem]"
            style="-webkit-text-stroke: 3px var(--gold)"
            aria-hidden="true"
        >
            {{ status }}
        </p>

        <component :is="current.illustration" class="relative -mt-6" />

        <p
            class="mt-6 text-sm font-semibold tracking-[0.15em] text-gold-text uppercase"
        >
            {{ $t(current.eyebrow) }} · {{ status }}
        </p>
        <h1
            id="error-title"
            class="mt-2 max-w-2xl text-4xl font-bold md:text-5xl"
        >
            {{ $t(current.title) }}
        </h1>
        <p class="mt-4 max-w-xl text-lg text-muted-foreground">
            {{ $t(current.text) }}
        </p>

        <div class="relative mt-8 flex flex-wrap justify-center gap-3">
            <Button
                v-if="canRetry"
                size="lg"
                class="rounded-full"
                @click="retry"
            >
                <RotateCw />
                {{ $t('Try again') }}
            </Button>
            <Button
                as-child
                size="lg"
                :variant="canRetry ? 'secondary' : 'default'"
                class="rounded-full"
            >
                <Link :href="isLoggedIn ? groupsIndex() : home()">
                    <Gift />
                    {{ isLoggedIn ? $t('Back to my groups') : $t('Back home') }}
                </Link>
            </Button>
            <Button
                v-if="!canRetry"
                size="lg"
                variant="secondary"
                class="rounded-full"
                @click="goBack"
            >
                <ArrowLeft />
                {{ $t('Go back') }}
            </Button>
        </div>
    </section>
</template>
