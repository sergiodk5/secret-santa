<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import { ArrowRight, Eye, Gift, RotateCcw, Shuffle } from '@lucide/vue';
import { computed, ref } from 'vue';
import DrawController from '@/actions/App/Http/Controllers/DrawController';
import MatchController from '@/actions/App/Http/Controllers/MatchController';
import InputError from '@/components/InputError.vue';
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
import type { GroupMember, GroupSummary, RevealedMatch } from '@/types';

const props = defineProps<{
    group: GroupSummary;
    members: GroupMember[];
    revealedMatches: RevealedMatch[];
    minimumPeople: number;
    can: { draw: boolean; reveal: boolean };
}>();

const redoOpen = ref(false);

const notReady = computed(() =>
    props.members.filter((member) => !member.wishlist_ready),
);
const hasEnoughPeople = computed(
    () => props.members.length >= props.minimumPeople,
);
</script>

<template>
    <section
        aria-labelledby="draw-title"
        class="space-y-4 rounded-xl border bg-muted/40 p-5"
    >
        <template v-if="group.status === 'open'">
            <h2 id="draw-title" class="text-lg font-semibold">
                {{ $t('The draw') }}
            </h2>

            <template v-if="can.draw">
                <p class="text-sm text-muted-foreground">
                    {{
                        $t(
                            'Everyone gets one person to buy for. Nobody draws themselves or anyone they are kept apart from.',
                        )
                    }}
                </p>
                <p v-if="!hasEnoughPeople" class="text-sm font-medium">
                    {{
                        $t('You need at least :count people to draw names.', {
                            count: String(minimumPeople),
                        })
                    }}
                </p>
                <Dialog v-else>
                    <DialogTrigger as-child>
                        <Button>
                            <Shuffle />
                            {{ $t('Start the draw') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="DrawController.store.form(group.id)"
                            class="space-y-6"
                            v-slot="{ errors, processing }"
                        >
                            <DialogHeader>
                                <DialogTitle>{{
                                    $t('Draw names now?')
                                }}</DialogTitle>
                                <DialogDescription>
                                    {{
                                        $t(
                                            'The group will be locked: no new members and no wishlist changes. Everyone gets an email to come and unwrap their match.',
                                        )
                                    }}
                                </DialogDescription>
                            </DialogHeader>
                            <div
                                v-if="notReady.length > 0"
                                role="alert"
                                class="rounded-lg border border-amber-500/50 bg-amber-50 p-3 text-sm dark:bg-amber-950/30"
                            >
                                {{
                                    $t(
                                        'Not ready yet: :names. Their Santas will only see what is on their lists now.',
                                        {
                                            names: notReady
                                                .map((member) => member.name)
                                                .join(', '),
                                        },
                                    )
                                }}
                            </div>
                            <InputError :message="errors.draw" />
                            <DialogFooter class="gap-2">
                                <DialogClose as-child>
                                    <Button type="button" variant="secondary">
                                        {{ $t('Wait a bit') }}
                                    </Button>
                                </DialogClose>
                                <Button type="submit" :disabled="processing">
                                    <Spinner v-if="processing" />
                                    {{ $t('Draw names') }}
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>
            </template>

            <p v-else class="text-sm text-muted-foreground">
                {{
                    $t(
                        'The organizer will draw names when everyone is ready. Make sure your wishlist is done!',
                    )
                }}
            </p>
        </template>

        <template v-else-if="group.status === 'drawn'">
            <h2 id="draw-title" class="text-lg font-semibold">
                {{ $t('Names are drawn!') }}
            </h2>
            <p class="text-sm text-muted-foreground">
                {{
                    $t(
                        'Unwrap your match to see who you are buying for. Only you can see it.',
                    )
                }}
            </p>
            <div class="flex flex-wrap gap-2">
                <Button as-child>
                    <Link :href="MatchController.show(group.id)">
                        <Gift />
                        {{ $t('Unwrap your match') }}
                    </Link>
                </Button>

                <Dialog v-if="can.reveal">
                    <DialogTrigger as-child>
                        <Button variant="secondary">
                            <Eye />
                            {{ $t('Reveal all matches') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="DrawController.reveal.form(group.id)"
                            class="space-y-6"
                            v-slot="{ processing }"
                        >
                            <DialogHeader>
                                <DialogTitle>{{
                                    $t('Reveal every match?')
                                }}</DialogTitle>
                                <DialogDescription>
                                    {{
                                        $t(
                                            'Everyone in the group will see who gave to whom. Do this when the gifts are opened. It cannot be undone.',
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
                                <Button type="submit" :disabled="processing">
                                    <Spinner v-if="processing" />
                                    {{ $t('Reveal all matches') }}
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>

                <Dialog v-if="can.draw" v-model:open="redoOpen">
                    <DialogTrigger as-child>
                        <Button variant="ghost">
                            <RotateCcw />
                            {{ $t('Redo the draw') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="DrawController.store.form(group.id)"
                            @success="redoOpen = false"
                            class="space-y-6"
                            v-slot="{ errors, processing }"
                        >
                            <DialogHeader>
                                <DialogTitle>{{
                                    $t('Draw names again?')
                                }}</DialogTitle>
                                <DialogDescription>
                                    {{
                                        $t(
                                            'Everyone gets a new match and an email about it. Questions and answers from the current draw will be deleted.',
                                        )
                                    }}
                                </DialogDescription>
                            </DialogHeader>
                            <InputError :message="errors.draw" />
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
                                    {{ $t('Draw again') }}
                                </Button>
                            </DialogFooter>
                        </Form>
                    </DialogContent>
                </Dialog>
            </div>
        </template>

        <template v-else>
            <h2 id="draw-title" class="text-lg font-semibold">
                {{ $t('Who gave to whom') }}
            </h2>
            <ol class="grid gap-2">
                <li
                    v-for="match in revealedMatches"
                    :key="match.giver"
                    class="flex items-center gap-3 rounded-lg bg-background px-3 py-2 text-sm"
                >
                    <span class="flex-1 font-semibold">{{ match.giver }}</span>
                    <ArrowRight
                        class="size-4 shrink-0"
                        :aria-label="$t('gives to')"
                    />
                    <span class="flex-1 text-right">{{ match.receiver }}</span>
                </li>
            </ol>
            <Button as-child variant="secondary">
                <Link :href="MatchController.show(group.id)">
                    <Gift />
                    {{ $t('My match') }}
                </Link>
            </Button>
        </template>
    </section>
</template>
