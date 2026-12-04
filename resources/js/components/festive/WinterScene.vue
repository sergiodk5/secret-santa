<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { seededRandom } from './seeded';
import Snowfall from './Snowfall.vue';

const props = withDefaults(
    defineProps<{
        parallax?: boolean;
        height?: string;
        village?: boolean;
        foreground?: boolean;
        compact?: boolean;
        snow?: number;
    }>(),
    {
        parallax: false,
        height: '20rem',
        village: true,
        foreground: true,
        compact: false,
        snow: 30,
    },
);

const random = seededRandom(21);
const stars = Array.from({ length: 44 }, () => ({
    x: Math.round(random() * 1440),
    y: Math.round(random() * 380),
    r: (0.8 + random() * 1.6).toFixed(1),
    delay: `${(random() * 3).toFixed(1)}s`,
}));

const scene = ref<HTMLElement | null>(null);
let frame = 0;

function onScroll(): void {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        scene.value?.style.setProperty(
            '--scroll',
            String(Math.min(window.scrollY, 900)),
        );
    });
}

onMounted(() => {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (props.parallax && !reducedMotion) {
        window.addEventListener('scroll', onScroll, { passive: true });
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    cancelAnimationFrame(frame);
});

const viewBox = props.compact ? '0 300 1440 420' : '0 0 1440 820';

const layer = (speed: number) => ({
    transform: `translate3d(0, calc(var(--scroll, 0) * ${speed} * 1px), 0)`,
});
</script>

<template>
    <div
        ref="scene"
        class="relative overflow-hidden"
        :style="{
            height,
            background:
                'linear-gradient(180deg, var(--sky-top) 0%, var(--sky-bottom) 75%)',
        }"
    >
        <svg
            class="absolute inset-0 size-full will-change-transform"
            :style="{ ...layer(0.6), opacity: 'var(--stars)' }"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <circle
                v-for="(star, index) in stars"
                :key="index"
                class="animate-twinkle"
                :cx="star.x"
                :cy="star.y"
                :r="star.r"
                :style="{ fill: '#fff6da', animationDelay: star.delay }"
            />
        </svg>

        <svg
            class="absolute inset-0 size-full will-change-transform"
            :style="layer(0.55)"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <circle
                cx="1130"
                cy="190"
                r="90"
                style="fill: var(--moon); opacity: 0.25"
            />
            <circle cx="1130" cy="190" r="58" style="fill: var(--moon)" />
        </svg>

        <svg
            class="absolute inset-0 size-full will-change-transform"
            :style="layer(0.4)"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <path
                d="M0 520 L140 410 L230 465 L360 335 L480 455 L600 385 L720 470 L860 345 L980 445 L1100 365 L1240 455 L1340 395 L1440 430 L1440 820 L0 820Z"
                style="fill: var(--hills-far)"
            />
            <path
                d="M360 335 L334 361 L350 357 L362 370 L376 356 L390 362Z M860 345 L834 371 L851 366 L862 378 L875 365 L889 370Z M1100 365 L1076 389 L1091 385 L1102 396 L1114 384 L1126 389Z M140 410 L118 432 L132 428 L142 438 L152 428 L163 431Z"
                style="fill: var(--snow); opacity: 0.9"
            />
        </svg>

        <svg
            class="absolute inset-0 size-full will-change-transform"
            :style="layer(0.25)"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <defs>
                <g id="winter-scene-pine">
                    <polygon
                        points="0,-64 -16,-36 -9,-36 -24,-10 -14,-10 -28,14 28,14 14,-10 24,-10 9,-36 16,-36"
                    />
                    <rect x="-4" y="14" width="8" height="10" />
                </g>
            </defs>
            <path
                d="M0 610 C200 548 360 566 520 594 C700 624 860 546 1040 566 C1200 584 1320 612 1440 594 L1440 820 L0 820Z"
                style="fill: var(--hills-near)"
            />
            <g style="fill: var(--tree)">
                <use
                    href="#winter-scene-pine"
                    transform="translate(70 590) scale(.9)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(120 584) scale(1.1)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(170 590) scale(.8)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(640 600) scale(.85)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(690 592) scale(1.05)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(1250 590) scale(1)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(1300 598) scale(.8)"
                />
                <use
                    href="#winter-scene-pine"
                    transform="translate(1390 596) scale(1.15)"
                />
            </g>
        </svg>

        <svg
            class="absolute inset-0 size-full will-change-transform"
            :style="layer(0.12)"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <path
                d="M0 684 C240 652 480 664 720 676 C960 688 1200 652 1440 670 L1440 820 L0 820Z"
                style="fill: var(--ground)"
            />
            <template v-if="village">
                <g transform="translate(300 600)">
                    <rect
                        x="0"
                        y="30"
                        width="96"
                        height="62"
                        style="fill: var(--house)"
                    />
                    <path
                        d="M-10 34 L48 -12 L106 34Z"
                        style="fill: var(--tree-dark)"
                    />
                    <path
                        d="M-12 36 L48 -14 L108 36 L98 38 L48 -2 L-2 38Z"
                        style="fill: var(--snow)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="16"
                        y="48"
                        width="18"
                        height="20"
                        rx="2"
                        style="fill: var(--window)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="62"
                        y="48"
                        width="18"
                        height="20"
                        rx="2"
                        style="fill: var(--window)"
                    />
                    <rect
                        x="40"
                        y="64"
                        width="16"
                        height="28"
                        style="fill: var(--tree-dark)"
                    />
                    <rect
                        x="70"
                        y="-6"
                        width="12"
                        height="22"
                        style="fill: var(--house)"
                    />
                </g>
                <g transform="translate(430 618) scale(.8)">
                    <rect
                        x="0"
                        y="30"
                        width="80"
                        height="56"
                        style="fill: var(--pine)"
                    />
                    <path
                        d="M-10 34 L40 -6 L90 34Z"
                        style="fill: var(--house)"
                    />
                    <path
                        d="M-12 36 L40 -8 L92 36 L82 38 L40 4 L-2 38Z"
                        style="fill: var(--snow)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="14"
                        y="46"
                        width="16"
                        height="18"
                        rx="2"
                        style="fill: var(--window)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="50"
                        y="46"
                        width="16"
                        height="18"
                        rx="2"
                        style="fill: var(--window)"
                    />
                </g>
                <g transform="translate(1000 612) scale(.9)">
                    <rect
                        x="0"
                        y="30"
                        width="110"
                        height="60"
                        style="fill: var(--house)"
                    />
                    <path
                        d="M-10 34 L55 -14 L120 34Z"
                        style="fill: var(--tree-dark)"
                    />
                    <path
                        d="M-12 36 L55 -16 L122 36 L112 38 L55 -4 L-2 38Z"
                        style="fill: var(--snow)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="14"
                        y="46"
                        width="20"
                        height="20"
                        rx="2"
                        style="fill: var(--window)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="45"
                        y="46"
                        width="20"
                        height="20"
                        rx="2"
                        style="fill: var(--window)"
                    />
                    <rect
                        class="animate-window-glow"
                        x="76"
                        y="46"
                        width="20"
                        height="20"
                        rx="2"
                        style="fill: var(--window)"
                    />
                </g>
            </template>
        </svg>

        <svg
            v-if="foreground"
            class="pointer-events-none absolute inset-0 z-10 size-full"
            :view-box.camel="viewBox"
            preserveAspectRatio="xMidYMax slice"
            aria-hidden="true"
        >
            <defs>
                <g id="winter-scene-big-pine">
                    <polygon
                        points="0,-150 -40,-86 -22,-86 -58,-30 -34,-30 -72,30 72,30 34,-30 58,-30 22,-86 40,-86"
                    />
                    <rect x="-9" y="30" width="18" height="22" />
                </g>
            </defs>
            <path
                d="M0 762 C300 722 520 742 760 752 C1000 762 1200 716 1440 736 L1440 820 L0 820Z"
                style="fill: var(--snow)"
            />
            <g style="fill: var(--tree-dark)">
                <use
                    href="#winter-scene-big-pine"
                    transform="translate(40 720) scale(1.2)"
                />
                <use
                    href="#winter-scene-big-pine"
                    transform="translate(1360 700) scale(1.35)"
                />
                <use
                    href="#winter-scene-big-pine"
                    transform="translate(1250 726) scale(.9)"
                />
            </g>
            <g class="animate-bob">
                <rect
                    x="1140"
                    y="712"
                    width="54"
                    height="42"
                    rx="3"
                    style="fill: var(--primary)"
                />
                <rect
                    x="1163"
                    y="712"
                    width="9"
                    height="42"
                    style="fill: var(--gold)"
                />
                <rect
                    x="1136"
                    y="704"
                    width="62"
                    height="12"
                    rx="2"
                    style="fill: var(--primary)"
                />
                <rect
                    x="1163"
                    y="704"
                    width="9"
                    height="12"
                    style="fill: var(--gold)"
                />
                <path
                    d="M1167 704 c-10 -14 -24 -8 -16 0z M1167 704 c10 -14 24 -8 16 0z"
                    style="fill: var(--gold)"
                />
            </g>
        </svg>

        <Snowfall v-if="snow > 0" class="z-20" :count="snow" />

        <div class="relative z-30 h-full">
            <slot />
        </div>
    </div>
</template>
