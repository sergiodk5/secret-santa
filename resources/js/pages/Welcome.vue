<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import FestiveHeader from '@/components/FestiveHeader.vue';
import WinterScene from '@/components/festive/WinterScene.vue';
import { register } from '@/routes';
import { index as groupsIndex } from '@/routes/groups';

const page = usePage();
const isLoggedIn = computed(() => page.props.auth.user !== null);

const steps = [
    {
        title: 'Create a group',
        text: 'Name it, set a budget and a date. Make as many groups as you like: family, friends, office.',
        icon: 'M4 7h16v13H4zM2 7h20M12 7v13M12 7c-2-4-7-4-6-1 1 2 6 1 6 1zm0 0c2-4 7-4 6-1-1 2-6 1-6 1z',
    },
    {
        title: 'Invite by email',
        text: 'Everyone gets a festive invitation. One click to join, or a quick sign up first.',
        icon: 'M3 6h18v12H3zM3 7l9 6 9-6',
    },
    {
        title: 'Write your wishlist',
        text: 'Add what you would love to get, with links if you like, then mark your list ready.',
        icon: 'M7 3h10l3 3v15H4V3zM8 9h8M8 13h8M8 17h5',
    },
    {
        title: 'Draw names',
        text: 'The organizer starts the draw. Each Santa unwraps the name of their giftee, and only theirs.',
        icon: 'M3 15c3 0 4-3 7-3h7l3-4M5 19h14M7 15v4M17 15v4M14 8l2-4',
    },
];

const features = [
    'Each person only sees their own match',
    'Exclusions so partners never draw each other',
    'A budget everyone can see, in euros or any currency',
    'English and Greek',
];
</script>

<template>
    <Head :title="$t('Draw names. Keep the secret. Share the joy.')" />

    <div class="flex min-h-screen flex-col bg-background">
        <FestiveHeader />

        <main>
            <WinterScene parallax height="min(820px, 100svh)" :snow="48">
                <div
                    class="mx-auto w-full max-w-6xl px-4 pt-24 md:px-6 md:pt-32"
                    style="
                        transform: translate3d(
                            0,
                            calc(var(--scroll, 0) * 0.3px),
                            0
                        );
                    "
                >
                    <p
                        class="mb-3 text-sm font-semibold tracking-[0.15em] text-gold-text uppercase"
                    >
                        Μυστικός Άγιος Βασίλης · Secret Santa
                    </p>
                    <h1
                        class="max-w-2xl text-5xl leading-[1.05] font-bold md:text-6xl"
                    >
                        {{ $t('Draw names. Keep the secret. Share the joy.') }}
                    </h1>
                    <p
                        class="mt-5 max-w-xl text-lg leading-relaxed text-muted-foreground"
                    >
                        {{
                            $t(
                                'Make a group, invite your people by email, write your wishlists and let the sleigh do the drawing. Only you will know who you are buying for.',
                            )
                        }}
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link
                            :href="isLoggedIn ? groupsIndex() : register()"
                            class="rounded-full bg-primary px-6 py-3.5 text-lg font-bold text-primary-foreground shadow-lg shadow-primary/25 transition-transform hover:-translate-y-0.5"
                        >
                            {{
                                isLoggedIn
                                    ? $t('Go to my groups')
                                    : $t('Start a group')
                            }}
                        </Link>
                        <a
                            href="#how"
                            class="rounded-full border-2 border-border px-6 py-3.5 text-lg font-semibold"
                        >
                            {{ $t('See how it works') }}
                        </a>
                    </div>
                </div>
            </WinterScene>

            <section
                id="how"
                aria-labelledby="how-title"
                class="bg-snow px-4 pt-16 pb-24 text-[#2b1d14] md:px-6"
            >
                <div class="mx-auto max-w-6xl">
                    <p
                        class="text-center text-sm font-semibold tracking-[0.15em] text-[#80601a] uppercase"
                    >
                        {{ $t('Four steps to Christmas morning') }}
                    </p>
                    <h2
                        id="how-title"
                        class="mt-2 mb-12 text-center text-4xl font-bold md:text-5xl"
                    >
                        {{ $t('How it works') }}
                    </h2>
                    <ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <li
                            v-for="(step, index) in steps"
                            :key="step.title"
                            class="relative rounded-2xl border border-[#e6d9c2] bg-[#fffdf8] p-6"
                        >
                            <span
                                class="absolute top-4 right-5 font-display text-4xl font-bold text-[#eadcc2]"
                                aria-hidden="true"
                                >{{ index + 1 }}</span
                            >
                            <div
                                class="grid size-14 place-items-center rounded-2xl bg-[#f7e4e2] text-[#a11c25]"
                            >
                                <svg
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path :d="step.icon" />
                                </svg>
                            </div>
                            <h3 class="mt-5 mb-2 text-xl font-bold">
                                {{ $t(step.title) }}
                            </h3>
                            <p class="leading-relaxed text-[#6b5a4c]">
                                {{ $t(step.text) }}
                            </p>
                        </li>
                    </ol>
                </div>
            </section>

            <section aria-labelledby="extras-title" class="px-4 py-24 md:px-6">
                <div
                    class="mx-auto grid max-w-6xl items-center gap-14 md:grid-cols-2"
                >
                    <div>
                        <p
                            class="text-sm font-semibold tracking-[0.15em] text-gold-text uppercase"
                        >
                            {{ $t('Psst… what size are you?') }}
                        </p>
                        <h2
                            id="extras-title"
                            class="mt-2 mb-4 text-4xl leading-tight font-bold"
                        >
                            {{
                                $t(
                                    'Ask your giftee anything. They will never know it was you.',
                                )
                            }}
                        </h2>
                        <p
                            class="mb-6 text-lg leading-relaxed text-muted-foreground"
                        >
                            {{
                                $t(
                                    'After the draw, Santas can send anonymous questions to the person they are buying for. Couples can be kept apart with exclusions, and the organizer can reveal every match when the gifts are opened.',
                                )
                            }}
                        </p>
                        <ul class="grid gap-3 text-lg">
                            <li
                                v-for="feature in features"
                                :key="feature"
                                class="flex items-center gap-3"
                            >
                                <Check class="size-5 shrink-0 text-pine" />
                                {{ $t(feature) }}
                            </li>
                        </ul>
                    </div>
                    <div
                        class="grid gap-3 rounded-3xl border bg-card p-7 shadow-2xl shadow-black/10"
                        aria-hidden="true"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="grid size-11 place-items-center rounded-full bg-primary font-display text-lg font-bold text-primary-foreground"
                            >
                                ?
                            </div>
                            <div>
                                <p class="font-bold">{{ $t('Your Santa') }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ $t('anonymous') }}
                                </p>
                            </div>
                        </div>
                        <p
                            class="max-w-[85%] rounded-2xl rounded-bl-sm bg-muted px-4 py-3"
                        >
                            {{
                                $t(
                                    'Do you prefer dark or milk chocolate? And is a scarf a good idea?',
                                )
                            }}
                        </p>
                        <p
                            class="max-w-[85%] justify-self-end rounded-2xl rounded-br-sm bg-pine px-4 py-3 text-pine-foreground"
                        >
                            {{
                                $t(
                                    'Dark, always! A scarf would be lovely, something green.',
                                )
                            }}
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <footer
            class="relative overflow-hidden bg-pine px-4 pt-28 pb-10 text-white md:px-6"
        >
            <svg
                class="absolute top-[-1px] left-0 h-20 w-full"
                viewBox="0 0 1440 90"
                preserveAspectRatio="none"
                aria-hidden="true"
            >
                <path
                    d="M0 0 H1440 V40 C1200 90 960 30 720 60 C480 90 240 30 0 70Z"
                    style="fill: var(--background)"
                />
            </svg>
            <div
                class="mx-auto flex max-w-6xl flex-wrap items-end justify-between gap-6"
            >
                <div>
                    <p
                        class="max-w-lg font-display text-4xl leading-tight font-bold"
                    >
                        {{ $t('Ready to draw names this year?') }}
                    </p>
                    <Link
                        :href="isLoggedIn ? groupsIndex() : register()"
                        class="mt-6 inline-block rounded-full bg-white px-6 py-3.5 font-bold text-[#1f4d3a] transition-transform hover:-translate-y-0.5"
                    >
                        {{ $t('Create your first group') }}
                    </Link>
                </div>
                <p class="text-sm text-white/80">
                    Secret Santa · Καλά Χριστούγεννα
                </p>
            </div>
        </footer>
    </div>
</template>
