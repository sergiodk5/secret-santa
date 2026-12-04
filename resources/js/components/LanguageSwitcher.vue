<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { update } from '@/routes/locale';

const page = usePage();
const currentLocale = computed(() => page.props.locale);

const labels: Record<string, string> = {
    en: 'EN',
    el: 'ΕΛ',
};

function switchTo(locale: string): void {
    if (locale === currentLocale.value) {
        return;
    }

    router.put(update(), { locale }, { preserveScroll: true });
}
</script>

<template>
    <div
        role="group"
        :aria-label="$t('Language')"
        class="inline-flex overflow-hidden rounded-full border text-xs font-semibold"
    >
        <button
            v-for="locale in page.props.locales"
            :key="locale"
            type="button"
            :aria-pressed="locale === currentLocale"
            class="min-h-8 px-3 transition-colors"
            :class="
                locale === currentLocale
                    ? 'bg-primary text-primary-foreground'
                    : 'hover:bg-accent'
            "
            @click="switchTo(locale)"
        >
            {{ labels[locale] ?? locale }}
        </button>
    </div>
</template>
