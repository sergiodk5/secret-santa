<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import InvitationController from '@/actions/App/Http/Controllers/InvitationController';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { formatGiftDate } from '@/lib/format';
import { home, login, logout, register } from '@/routes';

type InvitationState =
    | 'invalid'
    | 'pending'
    | 'expired'
    | 'accepted'
    | 'closed'
    | 'member'
    | 'wrong_account';

const props = defineProps<{
    state: InvitationState;
    invitation: {
        id: number;
        email: string;
        group_id: number;
        group_name: string;
        inviter_name: string;
        budget: string;
        gift_date: string | null;
    } | null;
}>();

defineOptions({
    layout: {
        title: 'Secret Santa invitation',
    },
});

const page = usePage();
const isLoggedIn = computed(() => page.props.auth.user !== null);
</script>

<template>
    <Head :title="$t('Secret Santa invitation')" />

    <div class="space-y-6 text-center">
        <template v-if="state === 'invalid' || !props.invitation">
            <p>{{ $t("This invitation link isn't valid.") }}</p>
            <Button as-child variant="secondary">
                <Link :href="home()">{{ $t('Go to the home page') }}</Link>
            </Button>
        </template>

        <template v-else>
            <div class="space-y-2 rounded-xl border p-5">
                <p class="text-sm text-muted-foreground">
                    {{
                        $t(':inviter invited you to', {
                            inviter: invitation!.inviter_name,
                        })
                    }}
                </p>
                <p class="text-2xl font-semibold">
                    {{ invitation!.group_name }}
                </p>
                <p class="text-sm text-muted-foreground">
                    {{ $t('Budget: :budget', { budget: invitation!.budget }) }}
                    <template v-if="invitation!.gift_date">
                        ·
                        {{
                            $t('gifts on :date', {
                                date: formatGiftDate(invitation!.gift_date),
                            })
                        }}
                    </template>
                </p>
            </div>

            <template v-if="state === 'pending' && !isLoggedIn">
                <p class="text-sm text-muted-foreground">
                    {{
                        $t('Create an account with :email to join.', {
                            email: invitation!.email,
                        })
                    }}
                </p>
                <div class="grid gap-3">
                    <Button as-child>
                        <Link :href="register()">{{
                            $t('Sign up and join')
                        }}</Link>
                    </Button>
                    <Button as-child variant="secondary">
                        <Link :href="login()">{{
                            $t('I already have an account')
                        }}</Link>
                    </Button>
                </div>
            </template>

            <div
                v-else-if="state === 'pending'"
                class="flex flex-wrap justify-center gap-3"
            >
                <Form
                    v-bind="InvitationController.decline.form(invitation!.id)"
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
                    v-bind="InvitationController.accept.form(invitation!.id)"
                    v-slot="{ processing }"
                >
                    <Button type="submit" :disabled="processing">
                        <Spinner v-if="processing" />
                        {{ $t('Join the group') }}
                    </Button>
                </Form>
            </div>

            <template v-else-if="state === 'wrong_account'">
                <p>
                    {{
                        $t(
                            "This invitation was sent to :email, but you're logged in as :current.",
                            {
                                email: invitation!.email,
                                current: page.props.auth.user.email,
                            },
                        )
                    }}
                </p>
                <p class="text-sm text-muted-foreground">
                    {{
                        $t(
                            'Log out, then open the invitation link again to sign up or log in with that address.',
                        )
                    }}
                </p>
                <Button as-child variant="secondary">
                    <Link :href="logout()" as="button">{{
                        $t('Log out')
                    }}</Link>
                </Button>
            </template>

            <template v-else-if="state === 'member'">
                <p>{{ $t("You're already in this group.") }}</p>
                <Button as-child>
                    <Link :href="GroupController.show(invitation!.group_id)">{{
                        $t('Open the group')
                    }}</Link>
                </Button>
            </template>

            <p v-else-if="state === 'expired'">
                {{
                    $t(
                        'This invitation has expired. Ask :inviter to send you a new one.',
                        { inviter: invitation!.inviter_name },
                    )
                }}
            </p>

            <p v-else-if="state === 'accepted'">
                {{ $t('This invitation has already been used.') }}
            </p>

            <p v-else-if="state === 'closed'">
                {{
                    $t(
                        "Names have already been drawn in this group, so it can't take new members.",
                    )
                }}
            </p>
        </template>
    </div>
</template>
