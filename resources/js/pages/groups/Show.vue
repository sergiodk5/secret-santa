<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Check, ChevronRight, ScrollText, UserMinus } from '@lucide/vue';
import { onMounted, ref } from 'vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import GroupMemberController from '@/actions/App/Http/Controllers/GroupMemberController';
import WishlistController from '@/actions/App/Http/Controllers/WishlistController';
import Sleigh from '@/components/festive/Sleigh.vue';
import WinterScene from '@/components/festive/WinterScene.vue';
import ConfirmAction from '@/components/groups/ConfirmAction.vue';
import DrawPanel from '@/components/groups/DrawPanel.vue';
import ExclusionsPanel from '@/components/groups/ExclusionsPanel.vue';
import GroupActions from '@/components/groups/GroupActions.vue';
import GroupProgress from '@/components/groups/GroupProgress.vue';
import GroupStatusBadge from '@/components/groups/GroupStatusBadge.vue';
import InviteMembers from '@/components/groups/InviteMembers.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { formatBudget, formatGiftDate } from '@/lib/format';
import { useBreadcrumbs } from '@/composables/useBreadcrumbs';
import { index } from '@/routes/groups';
import type {
    GroupExclusion,
    GroupInvitation,
    GroupMember,
    GroupSummary,
    RevealedMatch,
} from '@/types';

const props = defineProps<{
    group: GroupSummary;
    members: GroupMember[];
    invitations: GroupInvitation[];
    myWishlist: { items_count: number; ready: boolean };
    exclusions: GroupExclusion[];
    revealedMatches: RevealedMatch[];
    minimumPeople: number;
    can: {
        update: boolean;
        delete: boolean;
        invite: boolean;
        leave: boolean;
        manageExclusions: boolean;
        draw: boolean;
        reveal: boolean;
    };
    currencies: string[];
    locales: string[];
}>();

useBreadcrumbs([
    { title: 'My groups', href: index() },
    {
        title: props.group.name,
        href: GroupController.show(props.group.id),
    },
]);
const showSleigh = ref(false);

onMounted(() => {
    const key = `sleigh-seen-${props.group.id}`;

    if (props.group.status === 'drawn' && !sessionStorage.getItem(key)) {
        sessionStorage.setItem(key, '1');
        showSleigh.value = true;
    }
});

const avatarColors = [
    '#b3202a',
    '#1f4d3a',
    '#80601a',
    '#3a5a8c',
    '#7a3e6b',
    '#2e6b6b',
    '#8c4a2f',
];

function initials(name: string): string {
    return name
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
}
</script>

<template>
    <Head :title="group.name" />

    <WinterScene
        height="18rem"
        :village="false"
        :foreground="false"
        compact
        :snow="20"
    >
        <Sleigh v-if="showSleigh" />
        <div
            class="mx-auto flex h-full w-full max-w-6xl flex-wrap items-end justify-between gap-4 px-4 pb-16 md:px-6"
        >
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-4xl font-bold md:text-5xl">
                        {{ group.name }}
                    </h1>
                    <GroupStatusBadge :status="group.status" />
                </div>
                <ul class="flex flex-wrap gap-2 text-sm">
                    <li class="rounded-full border bg-card px-3.5 py-1.5">
                        {{
                            $t(':amount budget', {
                                amount: formatBudget(
                                    group.budget_amount,
                                    group.budget_currency,
                                ),
                            })
                        }}
                    </li>
                    <li
                        v-if="group.gift_date"
                        class="rounded-full border bg-card px-3.5 py-1.5"
                    >
                        {{
                            $t('gifts on :date', {
                                date: formatGiftDate(group.gift_date),
                            })
                        }}
                    </li>
                    <li class="rounded-full border bg-card px-3.5 py-1.5">
                        {{
                            $t('organized by :name', { name: group.owner_name })
                        }}
                    </li>
                </ul>
            </div>
            <GroupActions
                :group="group"
                :can="can"
                :currencies="currencies"
                :locales="locales"
            />
        </div>
    </WinterScene>

    <div class="mx-auto w-full max-w-6xl px-4 pt-8 md:px-6">
        <GroupProgress :status="group.status" />
    </div>

    <div
        class="mx-auto flex w-full max-w-6xl flex-wrap items-start gap-6 px-4 py-8 md:px-6"
    >
        <div class="grid min-w-0 flex-[999_1_34rem] gap-6">
            <section
                aria-labelledby="members-title"
                class="space-y-4 rounded-2xl border bg-card p-6"
            >
                <div
                    class="flex flex-wrap items-baseline justify-between gap-3"
                >
                    <h2 id="members-title" class="text-2xl font-bold">
                        {{ $t('Members') }}
                    </h2>
                    <span class="text-sm text-muted-foreground">
                        {{
                            $t(':total people · :ready wishlists ready', {
                                total: String(group.members_count),
                                ready: String(group.ready_count),
                            })
                        }}
                    </span>
                </div>
                <ul class="grid gap-3 sm:grid-cols-2">
                    <li
                        v-for="(member, index) in members"
                        :key="member.id"
                        class="flex items-center gap-3 rounded-2xl bg-background p-3"
                    >
                        <span
                            class="grid size-11 shrink-0 place-items-center rounded-full text-sm font-bold text-white"
                            :class="
                                member.wishlist_ready
                                    ? 'animate-ready-halo'
                                    : 'opacity-80'
                            "
                            :style="{
                                background:
                                    avatarColors[index % avatarColors.length],
                            }"
                            aria-hidden="true"
                            >{{ initials(member.name) }}</span
                        >
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold">
                                {{ member.name }}
                                <span
                                    v-if="member.is_you"
                                    class="font-normal text-muted-foreground"
                                    >{{ $t('(you)') }}</span
                                >
                            </p>
                            <p
                                class="flex items-center gap-1 text-sm"
                                :class="
                                    member.wishlist_ready
                                        ? 'font-semibold text-pine dark:text-[#8fd3ae]'
                                        : 'text-muted-foreground'
                                "
                            >
                                <Check
                                    v-if="member.wishlist_ready"
                                    class="size-4"
                                />
                                {{
                                    member.wishlist_ready
                                        ? $t('Wishlist ready')
                                        : $t('Still writing…')
                                }}
                            </p>
                        </div>
                        <Badge v-if="member.is_owner" variant="outline">
                            {{ $t('Organizer') }}
                        </Badge>
                        <ConfirmAction
                            v-else-if="member.can_remove"
                            :action="
                                GroupMemberController.destroy.form([
                                    group.id,
                                    member.id,
                                ])
                            "
                            :title="$t('Remove :name?', { name: member.name })"
                            :description="
                                $t(
                                    'Their wishlist in this group will be deleted.',
                                )
                            "
                            :confirm-label="$t('Remove')"
                        >
                            <Button
                                variant="ghost"
                                size="icon"
                                :aria-label="
                                    $t('Remove :name', { name: member.name })
                                "
                            >
                                <UserMinus />
                            </Button>
                        </ConfirmAction>
                    </li>
                </ul>
            </section>

            <InviteMembers
                v-if="can.invite"
                :group-id="group.id"
                :invitations="invitations"
            />
        </div>

        <aside class="grid min-w-0 flex-[1_1_20rem] gap-6">
            <DrawPanel
                :group="group"
                :members="members"
                :revealed-matches="revealedMatches"
                :minimum-people="minimumPeople"
                :can="can"
            />

            <Link
                :href="WishlistController.show(group.id)"
                class="flex items-center gap-4 rounded-2xl border bg-card p-5 transition-colors hover:border-gold"
            >
                <span
                    class="grid size-12 shrink-0 place-items-center rounded-xl bg-muted text-brand-text"
                >
                    <ScrollText class="size-6" />
                </span>
                <span class="flex-1">
                    <span class="block text-lg font-semibold">{{
                        $t('My wishlist')
                    }}</span>
                    <span class="text-sm text-muted-foreground">
                        {{
                            $t('Wishes: :count', {
                                count: String(myWishlist.items_count),
                            })
                        }}
                        ·
                        {{
                            myWishlist.ready ? $t('ready') : $t('not ready yet')
                        }}
                    </span>
                </span>
                <ChevronRight class="size-5" />
            </Link>

            <ExclusionsPanel
                v-if="can.manageExclusions && members.length > 1"
                :group-id="group.id"
                :members="members"
                :exclusions="exclusions"
            />
        </aside>
    </div>
</template>
