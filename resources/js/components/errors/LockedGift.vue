<script setup lang="ts">
import { ref } from 'vue';

const shaking = ref(false);
const tries = ref(0);

function peek(): void {
    tries.value += 1;
    shaking.value = false;
    requestAnimationFrame(() => (shaking.value = true));
}
</script>

<template>
    <div class="relative mx-auto h-72 w-80">
        <button
            type="button"
            class="absolute inset-0 origin-bottom cursor-pointer rounded-3xl focus-visible:ring-4 focus-visible:ring-ring/60 focus-visible:outline-none"
            :style="shaking ? { animation: 'nope-shake .6s ease-in-out' } : {}"
            :aria-label="$t('Try to open the present')"
            @click="peek"
            @animationend="shaking = false"
        >
            <svg class="size-full" viewBox="0 0 320 288" aria-hidden="true">
                <ellipse
                    cx="160"
                    cy="272"
                    rx="120"
                    ry="12"
                    fill="rgba(0,0,0,.12)"
                />
                <rect
                    x="70"
                    y="120"
                    width="180"
                    height="148"
                    rx="8"
                    style="fill: var(--pine)"
                />
                <rect
                    x="58"
                    y="96"
                    width="204"
                    height="34"
                    rx="8"
                    style="fill: var(--pine)"
                />
                <rect
                    x="148"
                    y="96"
                    width="24"
                    height="172"
                    style="fill: var(--gold)"
                />
                <rect
                    x="70"
                    y="180"
                    width="180"
                    height="20"
                    style="fill: var(--gold)"
                />
                <path
                    d="M160 96c-26-46-74-32-56-4 9 13 56 4 56 4zm0 0c26-46 74-32 56-4-9 13-56 4-56 4z"
                    style="fill: var(--gold)"
                />
                <g transform="translate(160 190)">
                    <path
                        d="M-16 -8 v-12 a16 16 0 0 1 32 0 v12"
                        fill="none"
                        stroke="#9aa3ad"
                        stroke-width="7"
                    />
                    <rect
                        x="-24"
                        y="-10"
                        width="48"
                        height="40"
                        rx="6"
                        fill="#c9ced4"
                    />
                    <circle cx="0" cy="6" r="5" fill="#5b636b" />
                    <rect x="-2" y="8" width="4" height="12" fill="#5b636b" />
                </g>
                <g
                    style="transform-origin: 250px 120px"
                    class="motion-safe:animate-[tag-swing_2.4s_ease-in-out_infinite]"
                >
                    <path
                        d="M250 120 C262 132 268 140 270 150"
                        fill="none"
                        stroke="var(--gold-text)"
                        stroke-width="2"
                    />
                    <path
                        d="M256 150 h52 l10 16 -10 16 h-52 z"
                        fill="#fffdf8"
                        stroke="#e6d9c2"
                        stroke-width="2"
                    />
                    <circle cx="264" cy="166" r="3" fill="#e6d9c2" />
                </g>
            </svg>
            <span
                class="pointer-events-none absolute top-[150px] right-1 w-16 rotate-6 text-center text-[10px] leading-tight font-bold text-[#a11c25]"
                aria-hidden="true"
                >{{ $t('NOT YOURS') }}</span
            >
        </button>
        <p
            v-if="tries > 0"
            class="absolute inset-x-0 -bottom-2 text-center text-sm font-semibold text-brand-text"
            role="status"
        >
            {{
                tries > 2
                    ? $t('Still locked. Santa is watching!')
                    : $t('Nice try!')
            }}
        </p>
    </div>
</template>
