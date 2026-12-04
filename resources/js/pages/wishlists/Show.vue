<script setup lang="ts">
import { Form, Head, router, setLayoutProps, usePoll } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowUp,
    ExternalLink,
    Lock,
    Pencil,
    Plus,
    Trash2,
} from '@lucide/vue';
import { ref } from 'vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import WishlistController from '@/actions/App/Http/Controllers/WishlistController';
import WishlistItemController from '@/actions/App/Http/Controllers/WishlistItemController';
import InputError from '@/components/InputError.vue';
import MessageThread from '@/components/MessageThread.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import WishlistItemFields from '@/components/wishlists/WishlistItemFields.vue';
import { formatBudget } from '@/lib/format';
import { index } from '@/routes/groups';
import type { ThreadMessage, WishlistItem } from '@/types';

const props = defineProps<{
    group: {
        id: number;
        name: string;
        budget_amount: number;
        budget_currency: string;
    };
    items: WishlistItem[];
    ready: boolean;
    canEdit: boolean;
    maxItems: number;
    santaThread: { assignment_id: number; messages: ThreadMessage[] } | null;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'My groups', href: index() },
        { title: props.group.name, href: GroupController.show(props.group.id) },
        {
            title: 'My wishlist',
            href: WishlistController.show(props.group.id),
        },
    ],
});

usePoll(
    30_000,
    { only: ['santaThread'] },
    { autoStart: props.santaThread !== null },
);

const readyError = ref<string>();
const openEditor = ref<number | null>(null);

function toggleReady(): void {
    router.put(
        WishlistController.ready(props.group.id),
        { ready: !props.ready },
        {
            preserveScroll: true,
            onSuccess: () => (readyError.value = undefined),
            onError: (errors) => (readyError.value = errors.ready),
        },
    );
}

function move(item: WishlistItem, direction: 'up' | 'down'): void {
    router.post(
        WishlistItemController.move([props.group.id, item.id]),
        { direction },
        { preserveScroll: true },
    );
}

function domainOf(url: string): string {
    try {
        return new URL(url).hostname.replace(/^www\./, '');
    } catch {
        return url;
    }
}
</script>

<template>
    <Head :title="$t('My wishlist')" />

    <div
        class="mx-auto flex w-full max-w-3xl flex-col gap-8 px-4 py-10 md:px-6"
    >
        <header class="space-y-1">
            <h1 class="text-4xl font-bold md:text-5xl">
                {{ $t('My wishlist') }}
            </h1>
            <p class="text-sm text-muted-foreground">
                {{
                    $t(
                        ':group · gifts up to :amount. Your Santa sees this list after the draw.',
                        {
                            group: group.name,
                            amount: formatBudget(
                                group.budget_amount,
                                group.budget_currency,
                            ),
                        },
                    )
                }}
            </p>
        </header>

        <div
            v-if="!canEdit"
            role="status"
            class="flex items-center gap-3 rounded-xl bg-muted p-4 text-sm"
        >
            <Lock class="size-5 shrink-0" />
            {{
                $t(
                    'Names have been drawn, so your list is sealed. Your Santa can still ask you questions.',
                )
            }}
        </div>

        <section
            v-else
            aria-labelledby="ready-title"
            class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border-2 bg-card p-5 transition-shadow duration-500"
            :class="
                ready
                    ? 'border-gold shadow-[0_0_24px_color-mix(in_srgb,var(--gold)_35%,transparent)]'
                    : ''
            "
        >
            <div>
                <h2 id="ready-title" class="font-semibold">
                    {{ $t('My list is ready') }}
                </h2>
                <p class="text-sm text-muted-foreground">
                    {{
                        ready
                            ? $t('The organizer can see you are done.')
                            : $t('Turn this on when your list is complete.')
                    }}
                </p>
                <InputError :message="readyError" />
            </div>
            <button
                type="button"
                role="switch"
                :aria-checked="ready"
                aria-labelledby="ready-title"
                class="relative h-8 w-14 shrink-0 rounded-full transition-colors"
                :class="ready ? 'bg-pine' : 'bg-muted-foreground/30'"
                @click="toggleReady"
            >
                <span
                    class="absolute top-1 left-1 size-6 rounded-full bg-white shadow transition-transform"
                    :class="ready ? 'translate-x-6' : ''"
                />
            </button>
        </section>

        <section
            aria-labelledby="items-title"
            class="relative -rotate-[0.4deg] rounded-t-md rounded-b-3xl lined-paper py-10 pr-6 pl-20 shadow-xl shadow-black/10 md:pr-9 md:pl-24"
        >
            <span
                class="absolute inset-y-0 left-14 w-0.5 bg-[var(--margin-line)] md:left-[4.25rem]"
                aria-hidden="true"
            />
            <svg
                class="absolute -top-7 right-5 rotate-[8deg]"
                width="84"
                height="84"
                viewBox="0 0 84 84"
                aria-hidden="true"
            >
                <rect
                    x="6"
                    y="6"
                    width="72"
                    height="72"
                    rx="4"
                    style="fill: var(--primary)"
                />
                <rect
                    x="10"
                    y="10"
                    width="64"
                    height="64"
                    rx="2"
                    fill="none"
                    stroke="#fff"
                    stroke-width="1.5"
                    stroke-dasharray="3 3"
                />
                <path
                    d="M42 22l5 11 12 1-9 8 3 12-11-6-11 6 3-12-9-8 12-1z"
                    fill="#ffe3a3"
                />
            </svg>
            <p class="mb-4 font-display text-2xl leading-10 italic">
                {{ $t('Dear Santa, this year I would love…') }}
            </p>
            <h2 id="items-title" class="sr-only">{{ $t('Wishes') }}</h2>
            <p
                v-if="items.length === 0"
                class="leading-10 text-muted-foreground italic"
            >
                {{ $t('Your list is empty. Add your first wish below.') }}
            </p>
            <ol v-else class="grid">
                <li
                    v-for="(item, position) in items"
                    :key="item.id"
                    class="flex min-h-20 items-start gap-3 pb-3"
                >
                    <span
                        class="w-6 shrink-0 font-display text-xl leading-10 font-bold text-brand-text"
                        >{{ position + 1 }}</span
                    >
                    <div class="min-w-0 flex-1">
                        <p
                            class="font-display text-xl leading-10 font-semibold wrap-break-word"
                        >
                            {{ item.title }}
                        </p>
                        <p
                            v-if="item.note"
                            class="text-sm wrap-break-word text-muted-foreground"
                        >
                            {{ item.note }}
                        </p>
                        <a
                            v-if="item.url"
                            :href="item.url"
                            target="_blank"
                            rel="noopener noreferrer nofollow"
                            class="inline-flex items-center gap-1 text-sm font-medium underline underline-offset-4"
                        >
                            {{ domainOf(item.url) }}
                            <ExternalLink class="size-3.5" />
                        </a>
                    </div>
                    <div v-if="canEdit" class="flex shrink-0 items-center">
                        <Button
                            variant="ghost"
                            size="icon"
                            :disabled="position === 0"
                            :aria-label="
                                $t('Move :title up', { title: item.title })
                            "
                            @click="move(item, 'up')"
                        >
                            <ArrowUp />
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon"
                            :disabled="position === items.length - 1"
                            :aria-label="
                                $t('Move :title down', { title: item.title })
                            "
                            @click="move(item, 'down')"
                        >
                            <ArrowDown />
                        </Button>
                        <Dialog
                            :open="openEditor === item.id"
                            @update:open="
                                (open) => (openEditor = open ? item.id : null)
                            "
                        >
                            <DialogTrigger as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    :aria-label="
                                        $t('Edit :title', { title: item.title })
                                    "
                                >
                                    <Pencil />
                                </Button>
                            </DialogTrigger>
                            <DialogContent>
                                <Form
                                    v-bind="
                                        WishlistItemController.update.form([
                                            group.id,
                                            item.id,
                                        ])
                                    "
                                    :options="{ preserveScroll: true }"
                                    class="space-y-6"
                                    v-slot="{ errors, processing }"
                                    @success="openEditor = null"
                                >
                                    <DialogHeader>
                                        <DialogTitle>{{
                                            $t('Edit wish')
                                        }}</DialogTitle>
                                    </DialogHeader>
                                    <WishlistItemFields
                                        :errors="errors"
                                        :item="item"
                                        :id-prefix="`edit-${item.id}`"
                                    />
                                    <DialogFooter class="gap-2">
                                        <DialogClose as-child>
                                            <Button
                                                type="button"
                                                variant="secondary"
                                            >
                                                {{ $t('Cancel') }}
                                            </Button>
                                        </DialogClose>
                                        <Button
                                            type="submit"
                                            :disabled="processing"
                                        >
                                            <Spinner v-if="processing" />
                                            {{ $t('Save') }}
                                        </Button>
                                    </DialogFooter>
                                </Form>
                            </DialogContent>
                        </Dialog>
                        <Form
                            v-bind="
                                WishlistItemController.destroy.form([
                                    group.id,
                                    item.id,
                                ])
                            "
                            :options="{ preserveScroll: true }"
                            v-slot="{ processing }"
                        >
                            <Button
                                type="submit"
                                variant="ghost"
                                size="icon"
                                :disabled="processing"
                                :aria-label="
                                    $t('Remove :title', { title: item.title })
                                "
                            >
                                <Trash2 />
                            </Button>
                        </Form>
                    </div>
                </li>
            </ol>
        </section>

        <section
            v-if="canEdit && items.length < maxItems"
            aria-labelledby="add-title"
            class="rounded-2xl border border-dashed bg-card p-5"
        >
            <h2 id="add-title" class="mb-4 font-semibold">
                {{ $t('Add a wish') }}
            </h2>
            <Form
                v-bind="WishlistItemController.store.form(group.id)"
                reset-on-success
                :options="{ preserveScroll: true }"
                class="space-y-4"
                v-slot="{ errors, processing }"
            >
                <WishlistItemFields :errors="errors" id-prefix="new" />
                <Button type="submit" :disabled="processing">
                    <Spinner v-if="processing" />
                    <Plus v-else />
                    {{ $t('Add to my list') }}
                </Button>
            </Form>
        </section>

        <section
            v-if="santaThread"
            aria-labelledby="santa-title"
            class="space-y-3 rounded-xl border p-5"
        >
            <div>
                <h2 id="santa-title" class="text-lg font-semibold">
                    {{ $t('Your Santa asks') }}
                </h2>
                <p class="text-sm text-muted-foreground">
                    {{ $t("You won't know who is asking.") }}
                </p>
            </div>
            <MessageThread
                :assignment-id="santaThread.assignment_id"
                :messages="santaThread.messages"
                :placeholder="$t('Answer your Santa…')"
                :input-label="$t('Your answer')"
                :empty-text="$t('Your Santa has not asked anything yet.')"
            />
        </section>
    </div>
</template>
