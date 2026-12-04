import { createInertiaApp, router } from '@inertiajs/vue3';
import {
    getActiveLanguage,
    i18nVue,
    loadLanguageAsync,
} from 'laravel-vue-i18n';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
                return null;
            case name.startsWith('auth/'):
            case name.startsWith('invitations/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app) => {
        app.use(i18nVue, {
            lang: document.documentElement.lang || 'en',
            resolve: async (lang: string) => {
                const languages = import.meta.glob<{
                    default: Record<string, string>;
                }>('../../lang/*.json');

                return await languages[`../../lang/${lang}.json`]();
            },
        });

        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

router.on('success', (event) => {
    const locale = event.detail.page.props.locale as string | undefined;

    if (locale && locale !== getActiveLanguage()) {
        document.documentElement.lang = locale;
        void loadLanguageAsync(locale);
    }
});

// This will listen for flash toast data from the server...
initializeFlashToast();
