<script setup lang="ts">
import { seededRandom } from './seeded';

const props = withDefaults(
    defineProps<{
        count?: number;
        distance?: number;
        seed?: number;
    }>(),
    { count: 40, distance: 900, seed: 7 },
);

const random = seededRandom(props.seed);

const flakes = Array.from({ length: props.count }, () => {
    const size = 3 + Math.round(random() * 5);

    return {
        left: `${(random() * 100).toFixed(1)}%`,
        size: `${size}px`,
        opacity: (0.5 + random() * 0.5).toFixed(2),
        duration: `${(8 + random() * 10).toFixed(1)}s`,
        delay: `-${(random() * 18).toFixed(1)}s`,
    };
});
</script>

<template>
    <div
        class="pointer-events-none absolute inset-0 overflow-hidden motion-reduce:hidden"
        aria-hidden="true"
        :style="{ '--fall-distance': `${distance}px` }"
    >
        <span
            v-for="(flake, index) in flakes"
            :key="index"
            class="absolute top-0 rounded-full bg-snow"
            :style="{
                left: flake.left,
                width: flake.size,
                height: flake.size,
                opacity: flake.opacity,
                animation: `snowfall ${flake.duration} linear ${flake.delay} infinite`,
            }"
        />
    </div>
</template>
