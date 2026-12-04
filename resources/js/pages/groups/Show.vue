<script setup lang="ts">
import { Form, Head, Link, setLayoutProps } from '@inertiajs/vue3';
import {
    Check,
    ChevronRight,
    LogOut,
    Pencil,
    ScrollText,
    Trash2,
    UserMinus,
} from '@lucide/vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import GroupMemberController from '@/actions/App/Http/Controllers/GroupMemberController';
import WishlistController from '@/actions/App/Http/Controllers/WishlistController';
import ConfirmAction from '@/components/groups/ConfirmAction.vue';
import DrawPanel from '@/components/groups/DrawPanel.vue';
import ExclusionsPanel from '@/components/groups/ExclusionsPanel.vue';
import GroupFormFields from '@/components/groups/GroupFormFields.vue';
import GroupStatusBadge from '@/components/groups/GroupStatusBadge.vue';
import InviteMembers from '@/components/groups/InviteMembers.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { formatBudget, formatGiftDate } from '@/lib/format';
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

setLayoutProps({
    breadcrumbs: [
        { title: 'My groups', href: index() },
        {
            title: props.group.name,
            href: GroupController.show(props.group.id),
        },
    ],
});
</script>

<template>
    <Head :title="group.name" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-8 p-4 md:p-8">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-semibold tracking-tight">
                        {{ group.name }}
                    </h1>
                    <GroupStatusBadge :status="group.status" />
                </div>
                <p class="text-sm text-muted-foreground">
                    {{
                        $t(':amount budget', {
                            amount: formatBudget(
                                group.budget_amount,
                                group.budget_currency,
                            ),
                        })
                    }}
                    <template v-if="group.gift_date">
                        ·
                        {{
                            $t('gifts on :date', {
                                date: formatGiftDate(group.gift_date),
                            })
                        }}
                    </template>
                    · {{ $t('organized by :name', { name: group.owner_name }) }}
                </p>
            </div>

            <div class="flex gap-2">
                <ConfirmAction
                    v-if="can.leave"
                    :action="GroupMemberController.leave.form(group.id)"
                    :title="$t('Leave “:name”?', { name: group.name })"
                    :description="
                        $t(
                            'Your wishlist in this group will be deleted. You can only come back with a new invitation.',
                        )
                    "
                    :confirm-label="$t('Leave group')"
                >
                    <Button variant="secondary">
                        <LogOut />
                        {{ $t('Leave group') }}
                    </Button>
                </ConfirmAction>

                <Dialog v-if="can.update">
                    <DialogTrigger as-child>
                        <Button variant="secondary">
                            <Pencil />
                            {{ $t('Edit') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="GroupController.update.form(group.id)"
                            class="space-y-6"
                            v-slot="{ errors, processing }"
                        >
                            <DialogHeader>
                                <DialogTitle>{{
                                    $t('Edit group')
                                }}</DialogTitle>
                                <DialogDescription>
                                    {{
                                        $t(
                                            'Changes are visible to every member.',
                                        )
                                    }}
                                </DialogDescription>
                            </DialogHeader>

                            <GroupFormFields
                                :errors="errors"
                                :currencies="currencies"
                                :locales="locales"
                                :group="group"
                            />

                            <DialogFooter class="gap-2">
                                <DialogClose as-child>
                                    <Button type="button" variant="secondary">
                                        {{ $t('Cancel') }}
                                    </Button>
                                </DialogClose>
                                <Button type="submit" :disabled="processing">
                                    <Spinner v-if="processing" />
                                    {{ $t('Save') }}
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>

                <Dialog v-if="can.delete">
                    <DialogTrigger as-child>
                        <Button variant="destructive">
                            <Trash2 />
                            {{ $t('Delete') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="GroupController.destroy.form(group.id)"
                            class="space-y-6"
                            v-slot="{ processing }"
                        >
                            <DialogHeader>
                                <DialogTitle>
                                    {{
                                        $t('Delete “:name”?', {
                                            name: group.name,
                                        })
                                    }}
                                </DialogTitle>
                                <DialogDescription>
                                    {{
                                        $t(
                                            'Every wishlist, match and message in this group will be deleted. This cannot be undone.',
                                        )
                                    }}
                                </DialogDescription>
                            </DialogHeader>
                            <DialogFooter class="gap-2">
                                <DialogClose as-child>
                                    <Button type="button" variant="secondary">
                                        {{ $t('Cancel') }}
                                    </Button>
                                </DialogClose>
                                <Button
                                    type="submit"
                                    variant="destructive"
                                    :disabled="processing"
                                >
                                    <Spinner v-if="processing" />
                                    {{ $t('Delete group') }}
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>
            </div>
        </header>

        <DrawPanel
            :group="group"
            :members="members"
            :revealed-matches="revealedMatches"
            :minimum-people="minimumPeople"
            :can="can"
        />

        <Link
            :href="WishlistController.show(group.id)"
            class="flex items-center gap-4 rounded-xl border p-4 transition-colors hover:bg-accent"
        >
            <ScrollText class="size-6 shrink-0 text-primary" />
            <span class="flex-1">
                <span class="block font-semibold">{{ $t('My wishlist') }}</span>
                <span class="text-sm text-muted-foreground">
                    {{
                        $t('Wishes: :count', {
                            count: String(myWishlist.items_count),
                        })
                    }}
                    ·
                    {{ myWishlist.ready ? $t('ready') : $t('not ready yet') }}
                </span>
            </span>
            <ChevronRight class="size-5" />
        </Link>

        <section aria-labelledby="members-title" class="space-y-4">
            <div class="flex items-baseline justify-between gap-3">
                <h2 id="members-title" class="text-lg font-semibold">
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
            <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <li
                    v-for="member in members"
                    :key="member.id"
                    class="flex items-center justify-between gap-3 rounded-xl border p-4"
                >
                    <div>
                        <p class="font-medium">
                            {{ member.name }}
                            <span
                                v-if="member.is_you"
                                class="text-muted-foreground"
                                >{{ $t('(you)') }}</span
                            >
                        </p>
                        <p
                            class="flex items-center gap-1 text-sm"
                            :class="
                                member.wishlist_ready
                                    ? 'text-green-700 dark:text-green-400'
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
                            $t('Their wishlist in this group will be deleted.')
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

        <ExclusionsPanel
            v-if="can.manageExclusions && members.length > 1"
            :group-id="group.id"
            :members="members"
            :exclusions="exclusions"
        />

        <InviteMembers
            v-if="can.invite"
            :group-id="group.id"
            :invitations="invitations"
        />
    </div>
</template>
