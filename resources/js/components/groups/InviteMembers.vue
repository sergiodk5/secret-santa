<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Mail, RotateCw, X } from '@lucide/vue';
import GroupInvitationController from '@/actions/App/Http/Controllers/GroupInvitationController';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import type { GroupInvitation } from '@/types';

defineProps<{
    groupId: number;
    invitations: GroupInvitation[];
}>();

function firstError(errors: Record<string, string>): string | undefined {
    return (
        errors.emails ??
        Object.entries(errors).find(([key]) => key.startsWith('emails.'))?.[1]
    );
}
</script>

<template>
    <section
        aria-labelledby="invite-title"
        class="space-y-4 rounded-xl border p-5"
    >
        <div class="space-y-1">
            <h2 id="invite-title" class="text-lg font-semibold">
                {{ $t('Invite people') }}
            </h2>
            <p class="text-sm text-muted-foreground">
                {{
                    $t(
                        'They get an email with a link to join. People without an account sign up first.',
                    )
                }}
            </p>
        </div>

        <Form
            v-bind="GroupInvitationController.store.form(groupId)"
            reset-on-success
            :options="{ preserveScroll: true }"
            class="grid gap-2"
            v-slot="{ errors, processing }"
        >
            <Label for="invite-emails">{{ $t('Email addresses') }}</Label>
            <textarea
                id="invite-emails"
                name="emails"
                rows="3"
                required
                class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm"
                :placeholder="
                    $t('One or more emails, separated by commas or new lines')
                "
            />
            <InputError :message="firstError(errors)" />
            <Button
                type="submit"
                class="justify-self-start"
                :disabled="processing"
            >
                <Spinner v-if="processing" />
                <Mail v-else />
                {{ $t('Send invitations') }}
            </Button>
        </Form>

        <ul v-if="invitations.length > 0" class="grid gap-2">
            <li
                v-for="invitation in invitations"
                :key="invitation.id"
                class="flex flex-wrap items-center gap-3 rounded-lg border border-dashed px-3 py-2"
            >
                <span class="min-w-40 flex-1 truncate font-medium">{{
                    invitation.email
                }}</span>
                <Badge v-if="invitation.expired" variant="outline">
                    {{ $t('Expired') }}
                </Badge>
                <Badge v-else variant="secondary">{{ $t('Invited') }}</Badge>
                <Form
                    v-bind="
                        GroupInvitationController.resend.form([
                            groupId,
                            invitation.id,
                        ])
                    "
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        size="sm"
                        variant="ghost"
                        :disabled="processing"
                    >
                        <RotateCw />
                        {{ $t('Resend') }}
                    </Button>
                </Form>
                <Form
                    v-bind="
                        GroupInvitationController.destroy.form([
                            groupId,
                            invitation.id,
                        ])
                    "
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        size="sm"
                        variant="ghost"
                        :disabled="processing"
                        :aria-label="
                            $t('Cancel invitation for :email', {
                                email: invitation.email,
                            })
                        "
                    >
                        <X />
                        {{ $t('Cancel') }}
                    </Button>
                </Form>
            </li>
        </ul>
    </section>
</template>
