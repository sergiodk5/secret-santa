<template>
    <svg class="mx-auto h-72 w-80" viewBox="0 0 320 288" aria-hidden="true">
        <ellipse cx="160" cy="272" rx="110" ry="12" fill="rgba(0,0,0,.12)" />
        <g
            v-for="(offset, index) in [-30, 0, 30]"
            :key="index"
            :transform="`translate(${150 + offset} 120)`"
        >
            <path
                d="M0 0 C-12 -16 12 -28 0 -44 C-12 -60 12 -70 0 -84"
                fill="none"
                stroke="currentColor"
                stroke-width="5"
                stroke-linecap="round"
                class="text-muted-foreground/60"
                :style="{
                    animation: `steam-rise 3s ease-in ${index * 0.8}s infinite`,
                }"
            />
        </g>
        <path
            d="M84 130 h132 l-12 130 a10 10 0 0 1 -10 9 h-88 a10 10 0 0 1 -10 -9z"
            style="fill: var(--primary)"
        />
        <path
            d="M216 150 c40 0 40 60 -6 64"
            fill="none"
            style="stroke: var(--primary)"
            stroke-width="14"
        />
        <ellipse cx="150" cy="130" rx="66" ry="12" fill="#5a3422" />
        <g class="motion-safe:animate-bob">
            <rect
                x="122"
                y="116"
                width="22"
                height="18"
                rx="5"
                fill="#fffdf8"
            />
            <rect
                x="152"
                y="112"
                width="20"
                height="18"
                rx="5"
                fill="#fbe3ea"
            />
        </g>
        <path
            d="M96 190 h108 M96 210 h108"
            style="stroke: var(--gold)"
            stroke-width="6"
            stroke-dasharray="4 10"
        />
        <g transform="translate(248 230)">
            <path
                d="M0 0 c-10 -24 22 -30 18 -8 c10 -6 18 6 8 12z"
                fill="#7a4a2a"
            />
            <circle cx="9" cy="-4" r="2" fill="#2b1d14" />
        </g>
    </svg>
</template>
