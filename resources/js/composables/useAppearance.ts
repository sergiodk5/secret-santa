import { router } from '@inertiajs/vue3';
import type { ComputedRef, Ref } from 'vue';
import { computed, ref } from 'vue';
import { update } from '@/routes/appearance';
import type { Appearance, ResolvedAppearance } from '@/types';

export type { Appearance, ResolvedAppearance };

export type UseAppearanceReturn = {
    appearance: Ref<Appearance>;
    resolvedAppearance: ComputedRef<ResolvedAppearance>;
    updateAppearance: (value: Appearance) => void;
};

export const NIGHT_STARTS_AT = 17;
export const DAY_STARTS_AT = 7;

const appearance = ref<Appearance>('auto');
const isNightNow = ref(false);
let switchTimer: ReturnType<typeof setTimeout> | undefined;

export function isNight(date: Date = new Date()): boolean {
    const hour = date.getHours();

    return hour >= NIGHT_STARTS_AT || hour < DAY_STARTS_AT;
}

export function millisecondsUntilNextSwitch(date: Date = new Date()): number {
    const next = new Date(date);
    const nextHour = isNight(date) ? DAY_STARTS_AT : NIGHT_STARTS_AT;

    next.setHours(nextHour, 0, 0, 0);

    if (next <= date) {
        next.setDate(next.getDate() + 1);
    }

    return next.getTime() - date.getTime();
}

function resolve(value: Appearance): ResolvedAppearance {
    if (value === 'auto') {
        return isNightNow.value ? 'dark' : 'light';
    }

    return value;
}

function applyTheme(animate: boolean): void {
    const root = document.documentElement;
    const shouldBeDark = resolve(appearance.value) === 'dark';

    if (root.classList.contains('dark') === shouldBeDark) {
        return;
    }

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (animate && !reducedMotion) {
        root.classList.add('theme-transition');
        setTimeout(() => root.classList.remove('theme-transition'), 1800);
    }

    root.classList.toggle('dark', shouldBeDark);
}

function scheduleAutoSwitch(): void {
    clearTimeout(switchTimer);
    isNightNow.value = isNight();

    if (appearance.value !== 'auto') {
        return;
    }

    switchTimer = setTimeout(() => {
        isNightNow.value = isNight();
        applyTheme(true);
        scheduleAutoSwitch();
    }, millisecondsUntilNextSwitch() + 1000);
}

function normalize(value: string | undefined): Appearance {
    return value === 'light' || value === 'dark' ? value : 'auto';
}

export function initializeTheme(): void {
    if (typeof window === 'undefined') {
        return;
    }

    appearance.value = normalize(document.documentElement.dataset.appearance);
    scheduleAutoSwitch();
    applyTheme(false);

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            scheduleAutoSwitch();
            applyTheme(true);
        }
    });
}

export function useAppearance(): UseAppearanceReturn {
    const resolvedAppearance = computed<ResolvedAppearance>(() =>
        resolve(appearance.value),
    );

    function updateAppearance(value: Appearance): void {
        appearance.value = value;
        document.documentElement.dataset.appearance = value;
        scheduleAutoSwitch();
        applyTheme(true);

        router.put(
            update(),
            { appearance: value },
            { preserveScroll: true, preserveState: true },
        );
    }

    return {
        appearance,
        resolvedAppearance,
        updateAppearance,
    };
}
