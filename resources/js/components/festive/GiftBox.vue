<script setup lang="ts">
import { ref } from 'vue';
import { seededRandom } from './seeded';

const emit = defineEmits<{ opened: [] }>();

const opening = ref(false);

const random = seededRandom(3);
const colors = ['#e0323f', '#f2b632', '#2e8b57', '#3a7bd5', '#ffffff'];
const confetti = Array.from({ length: 46 }, (_, index) => {
    const angle = random() * Math.PI * 2;
    const distance = 140 + random() * 220;

    return {
        '--dx': `${Math.round(Math.cos(angle) * distance)}px`,
        '--dy': `${Math.round(Math.sin(angle) * distance - 80)}px`,
        background: colors[index % colors.length],
        animation: `confetti-burst 1.6s cubic-bezier(0.1, 0.7, 0.3, 1) ${(random() * 0.2).toFixed(2)}s forwards`,
    };
});

function unwrap(): void {
    if (opening.value) {
        return;
    }

    opening.value = true;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    setTimeout(() => emit('opened'), reducedMotion ? 0 : 650);
}
</script>

<template>
    <div class="relative mx-auto h-80 w-72">
        <template v-if="opening">
            <span
                v-for="(piece, index) in confetti"
                :key="index"
                class="absolute top-[45%] left-1/2 h-3.5 w-2.5 rounded-sm motion-reduce:hidden"
                :style="piece"
                aria-hidden="true"
            />
        </template>
        <button
            type="button"
            class="absolute inset-0 cursor-pointer rounded-3xl focus-visible:ring-4 focus-visible:ring-ring/60 focus-visible:outline-none"
            :aria-label="$t('Unwrap your match')"
            @click="unwrap"
        >
            <svg
                class="size-full origin-bottom"
                :class="opening ? '' : 'animate-gift-wiggle'"
                viewBox="0 0 300 320"
                aria-hidden="true"
            >
                <ellipse
                    cx="150"
                    cy="306"
                    rx="120"
                    ry="12"
                    fill="rgba(0,0,0,.12)"
                />
                <rect
                    x="50"
                    y="140"
                    width="200"
                    height="164"
                    rx="8"
                    style="fill: var(--primary)"
                />
                <rect
                    x="135"
                    y="140"
                    width="30"
                    height="164"
                    style="fill: var(--gold)"
                />
                <g
                    class="transition-all duration-900 ease-[cubic-bezier(.2,.8,.3,1)]"
                    style="transform-box: fill-box; transform-origin: center"
                    :style="
                        opening
                            ? {
                                  transform:
                                      'translate(-120px, -260px) rotate(-38deg)',
                                  opacity: 0,
                              }
                            : {}
                    "
                >
                    <rect
                        x="36"
                        y="104"
                        width="228"
                        height="44"
                        rx="8"
                        style="fill: var(--primary)"
                    />
                    <rect
                        x="36"
                        y="136"
                        width="228"
                        height="12"
                        fill="rgba(0,0,0,.12)"
                    />
                    <rect
                        x="135"
                        y="104"
                        width="30"
                        height="44"
                        style="fill: var(--gold)"
                    />
                    <path
                        d="M150 104c-30-56-86-40-66-6 10 16 66 6 66 6zm0 0c30-56 86-40 66-6-10 16-66 6-66 6z"
                        style="fill: var(--gold)"
                    />
                    <circle
                        cx="150"
                        cy="102"
                        r="12"
                        style="fill: var(--gold-text)"
                    />
                </g>
                <rect
                    x="50"
                    y="210"
                    width="200"
                    height="22"
                    class="transition-opacity duration-400"
                    :style="{ fill: 'var(--gold)', opacity: opening ? 0 : 0.9 }"
                />
            </svg>
        </button>
    </div>
</template>
