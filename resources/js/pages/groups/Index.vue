<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Mail, Plus } from '@lucide/vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import InvitationController from '@/actions/App/Http/Controllers/InvitationController';
import GroupFormFields from '@/components/groups/GroupFormFields.vue';
import GroupStatusBadge from '@/components/groups/GroupStatusBadge.vue';
import Heading from '@/components/Heading.vue';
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

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-10 p-4 md:p-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <Heading
                :title="$t('My groups')"
                :description="
                    $t('Groups you organize and groups you were invited to.')
                "
            />

            <Dialog>
                <DialogTrigger as-child>
                    <Button data-test="new-group-button">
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

        <section
            v-if="invitations.length > 0"
            :aria-label="$t('Invitations')"
            class="space-y-3"
        >
            <div
                v-for="invitation in invitations"
                :key="invitation.id"
                role="status"
                class="flex flex-wrap items-center gap-4 rounded-xl border-2 border-dashed p-4"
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
            <h2 id="owned-title" class="text-lg font-semibold">
                {{ $t('Groups I organize') }}
            </h2>
            <p
                v-if="ownedGroups.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t("You haven't created a group yet.") }}
            </p>
            <ul v-else class="grid gap-4 md:grid-cols-2">
                <li v-for="group in ownedGroups" :key="group.id">
                    <Link
                        :href="GroupController.show(group.id)"
                        class="block rounded-xl border p-5 transition-colors hover:bg-accent"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-lg font-semibold">{{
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
                        <p class="mt-3 text-sm">
                            {{
                                $t(':ready of :total wishlists ready', {
                                    ready: String(group.ready_count),
                                    total: String(group.members_count),
                                })
                            }}
                        </p>
                    </Link>
                </li>
            </ul>
        </section>

        <section aria-labelledby="joined-title" class="space-y-4">
            <h2 id="joined-title" class="text-lg font-semibold">
                {{ $t("Groups I'm in") }}
            </h2>
            <p
                v-if="joinedGroups.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t('When someone invites you, their group shows up here.') }}
            </p>
            <ul v-else class="grid gap-4 md:grid-cols-2">
                <li v-for="group in joinedGroups" :key="group.id">
                    <Link
                        :href="GroupController.show(group.id)"
                        class="block rounded-xl border p-5 transition-colors hover:bg-accent"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-lg font-semibold">{{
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
                    </Link>
                </li>
            </ul>
        </section>
    </div>
</template>
