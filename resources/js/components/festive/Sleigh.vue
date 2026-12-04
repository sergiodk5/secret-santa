<template>
    <svg
        class="pointer-events-none absolute top-16 left-0 motion-reduce:hidden"
        style="
            animation: sleigh-flight 5.5s cubic-bezier(0.45, 0.05, 0.55, 0.95) 1
                forwards;
        "
        width="300"
        height="90"
        viewBox="0 0 300 90"
        aria-hidden="true"
    >
        <path
            d="M10 50 C60 40 100 46 140 40"
            style="
                fill: none;
                stroke: var(--gold-text);
                stroke-width: 1.5;
                stroke-dasharray: 3 5;
            "
        />
        <path
            d="M150 44c6-10 18-12 26-8l10-8 3 3-8 8c4 4 4 9 1 13h-30z"
            style="fill: var(--foreground)"
        />
        <path
            d="M160 52v12M178 52v12M186 26l6-12M190 28l10-8"
            style="fill: none; stroke: var(--foreground); stroke-width: 3"
        />
        <path
            d="M200 70h70c10 0 14-6 14-12M188 46h18"
            style="fill: none; stroke: var(--gold-text); stroke-width: 3"
        />
        <path d="M206 40h50l8 18h-62z" style="fill: var(--primary)" />
        <rect
            x="214"
            y="28"
            width="18"
            height="14"
            rx="2"
            style="fill: var(--pine)"
        />
        <rect
            x="234"
            y="24"
            width="16"
            height="18"
            rx="2"
            style="fill: var(--gold)"
        />
    </svg>
</template>
