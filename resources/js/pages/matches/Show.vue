<script setup lang="ts">
import { Head, usePoll } from '@inertiajs/vue3';
import { ExternalLink, Gift } from '@lucide/vue';
import { onMounted, ref, watch } from 'vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import MatchController from '@/actions/App/Http/Controllers/MatchController';
import GiftBox from '@/components/festive/GiftBox.vue';
import WinterScene from '@/components/festive/WinterScene.vue';
import MessageThread from '@/components/MessageThread.vue';
import { Button } from '@/components/ui/button';
import { formatBudget } from '@/lib/format';
import { useBreadcrumbs } from '@/composables/useBreadcrumbs';
import { index } from '@/routes/groups';
import type { ThreadMessage, WishlistItem } from '@/types';

const props = defineProps<{
    group: {
        id: number;
        name: string;
        budget_amount: number;
        budget_currency: string;
        gift_date: string | null;
    };
    assignmentId: number;
    receiverName: string;
    wishes: WishlistItem[];
    thread: ThreadMessage[];
}>();

useBreadcrumbs([
    { title: 'My groups', href: index() },
    { title: props.group.name, href: GroupController.show(props.group.id) },
    { title: 'My match', href: MatchController.show(props.group.id) },
]);

usePoll(30_000, { only: ['thread'] });

const seenKey = `match-unwrapped-${props.assignmentId}`;
const unwrapped = ref(false);

onMounted(() => {
    unwrapped.value = sessionStorage.getItem(seenKey) === '1';
});

watch(unwrapped, (value) => {
    if (value) {
        sessionStorage.setItem(seenKey, '1');
    }
});

function domainOf(url: string): string {
    try {
        return new URL(url).hostname.replace(/^www\./, '');
    } catch {
        return url;
    }
}
</script>

<template>
    <Head :title="$t('My match')" />

    <div
        class="mx-auto flex w-full max-w-3xl flex-col gap-8 px-4 pb-12 md:px-6"
    >
        <WinterScene
            height="auto"
            :village="false"
            :snow="30"
            class="-mx-4 rounded-b-3xl md:-mx-6"
        >
            <section
                aria-labelledby="match-title"
                class="px-4 pt-10 pb-36 text-center"
            >
                <template v-if="!unwrapped">
                    <h1 id="match-title" class="text-4xl font-bold">
                        {{ $t('Your match is waiting') }}
                    </h1>
                    <p class="mt-2 mb-4 text-lg text-muted-foreground">
                        {{ $t('Only you will see who it is.') }}
                    </p>
                    <GiftBox @opened="unwrapped = true" />
                    <p class="font-semibold text-brand-text">
                        {{ $t('Tap the gift to unwrap it') }}
                    </p>
                </template>
                <div
                    v-else
                    class="mx-auto mt-6 max-w-sm animate-rise-in rounded-3xl border-2 border-gold bg-card px-6 py-7 shadow-2xl shadow-black/20"
                >
                    <p
                        class="text-sm font-semibold tracking-[0.15em] text-gold-text uppercase"
                    >
                        {{ $t('You are Secret Santa for') }}
                    </p>
                    <h1 id="match-title" class="mt-2 text-5xl font-bold">
                        {{ receiverName }}
                    </h1>
                    <svg
                        class="mx-auto mt-1 block"
                        width="200"
                        height="22"
                        viewBox="0 0 200 22"
                        aria-hidden="true"
                    >
                        <path
                            d="M4 14 C40 2 70 22 100 12 C130 2 160 20 196 8"
                            style="
                                fill: none;
                                stroke: var(--gold);
                                stroke-width: 3;
                                stroke-linecap: round;
                                stroke-dasharray: 400;
                                animation: draw-line 1.2s 0.9s ease-out both;
                            "
                        />
                    </svg>
                    <p class="mt-2 text-sm text-muted-foreground">
                        {{ $t('Shh… only you can see this.') }}
                    </p>
                </div>
            </section>
        </WinterScene>

        <template v-if="unwrapped">
            <section aria-labelledby="wishes-title" class="space-y-3">
                <div
                    class="flex flex-wrap items-baseline justify-between gap-2"
                >
                    <h2 id="wishes-title" class="text-lg font-semibold">
                        {{ $t(':name’s wishlist', { name: receiverName }) }}
                    </h2>
                    <span class="text-sm text-muted-foreground">
                        {{
                            $t('Up to :amount', {
                                amount: formatBudget(
                                    group.budget_amount,
                                    group.budget_currency,
                                ),
                            })
                        }}
                    </span>
                </div>
                <p
                    v-if="wishes.length === 0"
                    class="rounded-xl border border-dashed p-6 text-center text-sm text-muted-foreground"
                >
                    {{
                        $t(
                            ':name did not write any wishes. Ask them a question below!',
                            { name: receiverName },
                        )
                    }}
                </p>
                <ol v-else class="grid gap-3">
                    <li
                        v-for="(wish, position) in wishes"
                        :key="wish.id"
                        class="flex items-start gap-3 rounded-xl border p-4"
                    >
                        <span
                            class="grid size-8 shrink-0 place-items-center rounded-lg bg-primary text-sm font-semibold text-primary-foreground"
                            >{{ position + 1 }}</span
                        >
                        <div class="min-w-0 flex-1 space-y-1">
                            <p class="font-semibold wrap-break-word">
                                {{ wish.title }}
                            </p>
                            <p
                                v-if="wish.note"
                                class="text-sm wrap-break-word text-muted-foreground"
                            >
                                {{ wish.note }}
                            </p>
                        </div>
                        <Button
                            v-if="wish.url"
                            as-child
                            variant="secondary"
                            size="sm"
                        >
                            <a
                                :href="wish.url"
                                target="_blank"
                                rel="noopener noreferrer nofollow"
                            >
                                {{ domainOf(wish.url) }}
                                <ExternalLink />
                            </a>
                        </Button>
                    </li>
                </ol>
            </section>

            <section
                aria-labelledby="ask-title"
                class="space-y-3 rounded-xl border p-5"
            >
                <div>
                    <h2 id="ask-title" class="text-lg font-semibold">
                        {{ $t('Ask :name', { name: receiverName }) }}
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('Your questions are sent anonymously.') }}
                    </p>
                </div>
                <MessageThread
                    :assignment-id="assignmentId"
                    :messages="thread"
                    :placeholder="$t('Ask something…')"
                    :input-label="$t('Your question')"
                    :empty-text="
                        $t(
                            'No questions yet. Not sure about a size or colour? Ask!',
                        )
                    "
                />
            </section>
        </template>
    </div>
</template>
