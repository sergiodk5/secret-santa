<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import BrandLogo from '@/components/BrandLogo.vue';
import StringLights from '@/components/festive/StringLights.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeMenu from '@/components/ThemeMenu.vue';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { getInitials } from '@/composables/useInitials';
import { home, login, register } from '@/routes';
import { index as groupsIndex } from '@/routes/groups';

const page = usePage();
const user = computed(
    () => page.props.auth.user as typeof page.props.auth.user | null,
);
const { isCurrentUrl } = useCurrentUrl();
</script>

<template>
    <header class="relative z-40 bg-primary text-white">
        <div
            class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 md:px-6"
        >
            <Link
                :href="user ? groupsIndex() : home()"
                class="rounded-md text-white focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
            >
                <BrandLogo />
            </Link>

            <nav
                :aria-label="$t('Main')"
                class="flex flex-wrap items-center gap-2"
            >
                <Link
                    v-if="user"
                    :href="groupsIndex()"
                    class="rounded-full px-3 py-2 text-sm font-semibold underline-offset-8 hover:underline"
                    :class="isCurrentUrl(groupsIndex()) ? 'underline' : ''"
                    :aria-current="
                        isCurrentUrl(groupsIndex()) ? 'page' : undefined
                    "
                >
                    {{ $t('My groups') }}
                </Link>

                <LanguageSwitcher tone="brand" />
                <ThemeMenu />

                <DropdownMenu v-if="user">
                    <DropdownMenuTrigger as-child>
                        <Button
                            variant="ghost"
                            size="icon"
                            class="size-10 rounded-full p-0 hover:bg-transparent"
                            :aria-label="$t('Account menu')"
                        >
                            <Avatar class="size-10 border-2 border-[#ffe3a3]">
                                <AvatarFallback
                                    class="bg-[#7e1820] text-sm font-bold text-white"
                                >
                                    {{ getInitials(user.name) }}
                                </AvatarFallback>
                            </Avatar>
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" class="w-56">
                        <UserMenuContent :user="user" />
                    </DropdownMenuContent>
                </DropdownMenu>

                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-full px-3 py-2 text-sm font-semibold hover:underline"
                    >
                        {{ $t('Log in') }}
                    </Link>
                    <Link
                        :href="register()"
                        class="rounded-full bg-white px-4 py-2 text-sm font-bold text-brand-text hover:bg-white/90 dark:text-[#a11c25]"
                    >
                        {{ $t('Sign up') }}
                    </Link>
                </template>
            </nav>
        </div>
        <StringLights class="absolute -bottom-6 left-0" />
    </header>
</template>
