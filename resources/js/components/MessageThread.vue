<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Send } from '@lucide/vue';
import MessageController from '@/actions/App/Http/Controllers/MessageController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { ThreadMessage } from '@/types';

defineProps<{
    assignmentId: number;
    messages: ThreadMessage[];
    placeholder: string;
    emptyText: string;
    inputLabel: string;
}>();
</script>

<template>
    <div class="space-y-4">
        <p v-if="messages.length === 0" class="text-sm text-muted-foreground">
            {{ emptyText }}
        </p>
        <ol v-else class="grid gap-2" aria-live="polite">
            <li
                v-for="message in messages"
                :key="message.id"
                class="max-w-[85%] rounded-2xl px-4 py-2 text-sm whitespace-pre-line"
                :class="
                    message.from_me
                        ? 'justify-self-end rounded-br-sm bg-primary text-primary-foreground'
                        : 'justify-self-start rounded-bl-sm bg-muted'
                "
            >
                {{ message.body }}
            </li>
        </ol>

        <Form
            v-bind="MessageController.store.form(assignmentId)"
            reset-on-success
            :options="{ preserveScroll: true }"
            class="space-y-1"
            v-slot="{ errors, processing }"
        >
            <div class="flex gap-2">
                <Input
                    name="body"
                    required
                    maxlength="1000"
                    autocomplete="off"
                    :aria-label="inputLabel"
                    :placeholder="placeholder"
                />
                <Button type="submit" :disabled="processing">
                    <Send />
                    {{ $t('Send') }}
                </Button>
            </div>
            <InputError :message="errors.body" />
        </Form>
    </div>
</template>
