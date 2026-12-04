<script setup lang="ts">
import { ref } from 'vue';

const escaped = ref(false);
</script>

<template>
    <div class="relative mx-auto h-72 w-80">
        <svg
            class="absolute inset-0 size-full"
            viewBox="0 0 320 288"
            aria-hidden="true"
        >
            <ellipse
                cx="160"
                cy="272"
                rx="130"
                ry="12"
                fill="rgba(0,0,0,.12)"
            />
            <path
                d="M70 150 L250 150 L240 268 L80 268 Z"
                style="fill: var(--primary)"
            />
            <path
                d="M70 150 L250 150 L244 176 L76 176 Z"
                fill="rgba(0,0,0,.18)"
            />
            <rect
                x="148"
                y="150"
                width="24"
                height="118"
                style="fill: var(--gold)"
            />
            <g transform="translate(206 222) rotate(24)">
                <rect
                    x="-6"
                    y="-24"
                    width="120"
                    height="34"
                    rx="6"
                    style="fill: var(--primary)"
                />
                <rect
                    x="46"
                    y="-24"
                    width="20"
                    height="34"
                    style="fill: var(--gold)"
                />
            </g>
            <path
                d="M120 268c-18-4-34 2-44-6 12-2 26-6 44 6z"
                style="fill: var(--gold)"
            />
            <g
                class="motion-safe:animate-[float-number_3s_ease-in-out_infinite]"
            >
                <path
                    d="M100 150 l-14 -18 M220 150 l12 -20"
                    style="
                        stroke: var(--gold-text);
                        stroke-width: 3;
                        stroke-linecap: round;
                    "
                />
            </g>
        </svg>

        <button
            type="button"
            class="absolute top-[118px] left-[148px] grid size-12 cursor-pointer place-items-center rounded-full hover:[animation-play-state:paused] focus-visible:ring-4 focus-visible:ring-ring/60 focus-visible:outline-none focus-visible:[animation-play-state:paused]"
            :class="
                escaped
                    ? '[animation:moth-escape_1.4s_cubic-bezier(.4,0,.6,1)_forwards]'
                    : '[animation:moth-flutter_6s_ease-in-out_infinite]'
            "
            :aria-label="$t('Shoo the moth away')"
            :disabled="escaped"
            @click="escaped = true"
        >
            <svg width="40" height="32" viewBox="0 0 40 32" aria-hidden="true">
                <g
                    style="transform-origin: 20px 16px"
                    class="motion-safe:animate-[moth-wings_0.18s_ease-in-out_infinite]"
                >
                    <path
                        d="M20 16 C8 0 0 6 4 16 C0 26 8 30 20 16Z"
                        fill="#c9b99a"
                    />
                    <path
                        d="M20 16 C32 0 40 6 36 16 C40 26 32 30 20 16Z"
                        fill="#c9b99a"
                    />
                    <circle cx="10" cy="12" r="2" fill="#8a7a5c" />
                    <circle cx="30" cy="12" r="2" fill="#8a7a5c" />
                </g>
                <ellipse cx="20" cy="16" rx="3" ry="8" fill="#6b5a4c" />
                <path
                    d="M19 8 l-4 -6 M21 8 l4 -6"
                    stroke="#6b5a4c"
                    stroke-width="1.2"
                />
            </svg>
        </button>
        <p
            v-if="escaped"
            class="absolute inset-x-0 -bottom-2 text-center text-sm font-semibold text-gold-text"
            role="status"
        >
            {{ $t('Bye, moth. Still no socks though.') }}
        </p>
    </div>
</template>
