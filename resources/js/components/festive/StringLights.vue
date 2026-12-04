<script setup lang="ts">
const colors = ['#e0323f', '#f2b632', '#2e8b57', '#3a7bd5'];

const bulbs = Array.from({ length: 24 }, (_, index) => ({
    x: 30 + index * 60,
    color: colors[index % colors.length],
    delay: `${(index % 4) * 0.55}s`,
}));
</script>

<template>
    <svg
        class="pointer-events-none block h-7 w-full"
        viewBox="0 0 1440 30"
        preserveAspectRatio="xMidYMid slice"
        aria-hidden="true"
    >
        <path
            d="M0 4 Q30 22 60 4 T120 4 T180 4 T240 4 T300 4 T360 4 T420 4 T480 4 T540 4 T600 4 T660 4 T720 4 T780 4 T840 4 T900 4 T960 4 T1020 4 T1080 4 T1140 4 T1200 4 T1260 4 T1320 4 T1380 4 T1440 4"
            fill="none"
            stroke="#1f2a22"
            stroke-width="2"
        />
        <g
            v-for="bulb in bulbs"
            :key="bulb.x"
            class="animate-twinkle"
            :style="{ animationDelay: bulb.delay }"
        >
            <rect
                :x="bulb.x - 3"
                y="11"
                width="6"
                height="5"
                rx="1"
                fill="#2b2b2b"
            />
            <ellipse :cx="bulb.x" cy="21" rx="5" ry="7" :fill="bulb.color" />
        </g>
    </svg>
</template>
