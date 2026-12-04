<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Mail, Plus } from '@lucide/vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import InvitationController from '@/actions/App/Http/Controllers/InvitationController';
import GroupFormFields from '@/components/groups/GroupFormFields.vue';
import GroupStatusBadge from '@/components/groups/GroupStatusBadge.vue';
import WinterScene from '@/components/festive/WinterScene.vue';
import GiftTag from '@/components/groups/GiftTag.vue';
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
import type { GroupSummary, ReceivedInvitation } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'My groups', href: index() }],
    },
});

defineProps<{
    invitations: ReceivedInvitation[];
    ownedGroups: GroupSummary[];
    joinedGroups: GroupSummary[];
    currencies: string[];
    locales: string[];
}>();
</script>

<template>
    <Head :title="$t('My groups')" />

    <WinterScene
        height="15rem"
        :village="false"
        :foreground="false"
        compact
        :snow="20"
    >
        <div
            class="mx-auto flex h-full w-full max-w-6xl flex-wrap items-end justify-between gap-4 px-4 pb-14 md:px-6"
        >
            <div>
                <p
                    class="mb-1 text-sm font-semibold tracking-[0.15em] text-gold-text uppercase"
                >
                    {{
                        $t(
                            'Groups you organize and groups you were invited to.',
                        )
                    }}
                </p>
                <h1 class="text-4xl font-bold md:text-5xl">
                    {{ $t('My groups') }}
                </h1>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button
                        size="lg"
                        class="rounded-full shadow-lg shadow-primary/25"
                        data-test="new-group-button"
                    >
                        <Plus />
                        {{ $t('New group') }}
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="GroupController.store.form()"
                        class="space-y-6"
                        v-slot="{ errors, processing }"
                    >
                        <DialogHeader>
                            <DialogTitle>{{ $t('New group') }}</DialogTitle>
                            <DialogDescription>
                                {{
                                    $t(
                                        'You will take part in the draw too. You can invite people right after creating the group.',
                                    )
                                }}
                            </DialogDescription>
                        </DialogHeader>

                        <GroupFormFields
                            :errors="errors"
                            :currencies="currencies"
                            :locales="locales"
                        />

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <Button type="button" variant="secondary">
                                    {{ $t('Cancel') }}
                                </Button>
                            </DialogClose>
                            <Button type="submit" :disabled="processing">
                                <Spinner v-if="processing" />
                                {{ $t('Create group') }}
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </WinterScene>

    <div
        class="mx-auto flex w-full max-w-6xl flex-col gap-12 px-4 py-10 md:px-6"
    >
        <section
            v-if="invitations.length > 0"
            :aria-label="$t('Invitations')"
            class="space-y-3"
        >
            <div
                v-for="invitation in invitations"
                :key="invitation.id"
                role="status"
                class="flex flex-wrap items-center gap-4 rounded-2xl border-2 border-dashed border-gold bg-card p-5"
            >
                <Mail class="size-6 shrink-0 text-primary" />
                <div class="min-w-56 flex-1">
                    <p class="font-semibold">
                        {{
                            $t(':inviter invited you to “:group”', {
                                inviter: invitation.inviter_name,
                                group: invitation.group.name,
                            })
                        }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        {{
                            formatBudget(
                                invitation.group.budget_amount,
                                invitation.group.budget_currency,
                            )
                        }}
                        <template v-if="invitation.group.gift_date">
                            ·
                            {{
                                $t('gifts on :date', {
                                    date: formatGiftDate(
                                        invitation.group.gift_date,
                                    ),
                                })
                            }}
                        </template>
                        ·
                        {{
                            $t(':count people so far', {
                                count: String(invitation.group.members_count),
                            })
                        }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <Form
                        v-bind="
                            InvitationController.decline.form(invitation.id)
                        "
                        v-slot="{ processing }"
                    >
                        <Button
                            type="submit"
                            variant="secondary"
                            :disabled="processing"
                        >
                            {{ $t('Decline') }}
                        </Button>
                    </Form>
                    <Form
                        v-bind="InvitationController.accept.form(invitation.id)"
                        v-slot="{ processing }"
                    >
                        <Button type="submit" :disabled="processing">
                            {{ $t('Join group') }}
                        </Button>
                    </Form>
                </div>
            </div>
        </section>

        <section aria-labelledby="owned-title" class="space-y-4">
            <h2 id="owned-title" class="text-2xl font-bold">
                {{ $t('Groups I organize') }}
            </h2>
            <p
                v-if="ownedGroups.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t("You haven't created a group yet.") }}
            </p>
            <ul v-else class="grid gap-x-8 gap-y-6 lg:grid-cols-2">
                <li v-for="group in ownedGroups" :key="group.id">
                    <GiftTag :href="GroupController.show(group.id)">
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-display text-2xl font-bold">{{
                                group.name
                            }}</span>
                            <GroupStatusBadge :status="group.status" />
                        </div>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{
                                formatBudget(
                                    group.budget_amount,
                                    group.budget_currency,
                                )
                            }}
                            <template v-if="group.gift_date">
                                ·
                                {{
                                    $t('gifts on :date', {
                                        date: formatGiftDate(group.gift_date),
                                    })
                                }}
                            </template>
                        </p>
                        <div class="mt-4 space-y-1.5">
                            <p class="text-sm text-muted-foreground">
                                {{
                                    $t(':ready of :total wishlists ready', {
                                        ready: String(group.ready_count),
                                        total: String(group.members_count),
                                    })
                                }}
                            </p>
                            <div
                                class="h-2 overflow-hidden rounded-full bg-muted"
                                aria-hidden="true"
                            >
                                <div
                                    class="h-full rounded-full bg-pine transition-[width]"
                                    :style="{
                                        width: `${Math.round((group.ready_count / Math.max(group.members_count, 1)) * 100)}%`,
                                    }"
                                />
                            </div>
                        </div>
                    </GiftTag>
                </li>
            </ul>
        </section>

        <section aria-labelledby="joined-title" class="space-y-4">
            <h2 id="joined-title" class="text-2xl font-bold">
                {{ $t("Groups I'm in") }}
            </h2>
            <p
                v-if="joinedGroups.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t('When someone invites you, their group shows up here.') }}
            </p>
            <ul v-else class="grid gap-x-8 gap-y-6 lg:grid-cols-2">
                <li v-for="group in joinedGroups" :key="group.id">
                    <GiftTag :href="GroupController.show(group.id)">
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-display text-2xl font-bold">{{
                                group.name
                            }}</span>
                            <GroupStatusBadge :status="group.status" />
                        </div>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{
                                $t('Organized by :name', {
                                    name: group.owner_name,
                                })
                            }}
                            ·
                            {{
                                formatBudget(
                                    group.budget_amount,
                                    group.budget_currency,
                                )
                            }}
                        </p>
                    </GiftTag>
                </li>
            </ul>
        </section>
    </div>
</template>
