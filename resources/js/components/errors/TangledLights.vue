<script setup lang="ts">
const bulbs = [
    { x: 92, y: 96, color: '#e0323f', delay: '0s' },
    { x: 140, y: 70, color: '#f2b632', delay: '.4s' },
    { x: 196, y: 92, color: '#2e8b57', delay: '1.1s' },
    { x: 232, y: 140, color: '#3a7bd5', delay: '.2s' },
    { x: 200, y: 190, color: '#e0323f', delay: '.8s' },
    { x: 140, y: 206, color: '#f2b632', delay: '1.5s' },
    { x: 96, y: 170, color: '#2e8b57', delay: '.6s' },
    { x: 150, y: 140, color: '#3a7bd5', delay: '1.9s' },
];
</script>

<template>
    <svg class="mx-auto h-72 w-80" viewBox="0 0 320 288" aria-hidden="true">
        <ellipse cx="160" cy="272" rx="120" ry="12" fill="rgba(0,0,0,.12)" />
        <path
            d="M20 250 C60 250 70 120 92 96 C120 60 170 50 196 92 C220 120 260 150 232 140 C200 130 230 200 200 190 C170 180 160 230 140 206 C120 180 70 200 96 170 C120 140 190 160 150 140 C110 120 130 260 300 250"
            fill="none"
            stroke="#1f2a22"
            stroke-width="3"
            stroke-linecap="round"
        />
        <g v-for="(bulb, index) in bulbs" :key="index">
            <rect
                :x="bulb.x - 4"
                :y="bulb.y - 14"
                width="8"
                height="7"
                rx="1.5"
                fill="#2b2b2b"
            />
            <ellipse
                :cx="bulb.x"
                :cy="bulb.y"
                rx="7"
                ry="10"
                :fill="bulb.color"
                :style="{
                    animation: `flicker 2.6s steps(1) ${bulb.delay} infinite`,
                }"
            />
        </g>
        <g
            transform="translate(232 140)"
            :style="{ animation: 'spark 2.2s ease-out infinite' }"
            style="transform-box: fill-box; transform-origin: center"
        >
            <path
                d="M0 -18 L4 -4 L18 0 L4 4 L0 18 L-4 4 L-18 0 L-4 -4Z"
                style="fill: var(--gold)"
            />
        </g>
        <g transform="translate(40 236)">
            <path d="M0 0 h28 v14 h-28z" fill="#5b636b" />
            <path d="M28 4 h10 M28 10 h10" stroke="#9aa3ad" stroke-width="3" />
        </g>
    </svg>
</template>
