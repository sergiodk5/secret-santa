<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import ExclusionController from '@/actions/App/Http/Controllers/ExclusionController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { GroupExclusion, GroupMember } from '@/types';

defineProps<{
    groupId: number;
    members: GroupMember[];
    exclusions: GroupExclusion[];
}>();
</script>

<template>
    <section
        aria-labelledby="exclusions-title"
        class="space-y-4 rounded-xl border p-5"
    >
        <div class="space-y-1">
            <h2 id="exclusions-title" class="text-lg font-semibold">
                {{ $t('Exclusions') }}
            </h2>
            <p class="text-sm text-muted-foreground">
                {{
                    $t(
                        'These people will never draw each other. Only you can see this list.',
                    )
                }}
            </p>
        </div>

        <ul v-if="exclusions.length > 0" class="grid gap-2">
            <li
                v-for="exclusion in exclusions"
                :key="exclusion.id"
                class="flex items-center gap-3 rounded-full bg-muted py-1 pr-1 pl-4 text-sm font-medium"
            >
                <span class="flex-1">{{ exclusion.first_name }}</span>
                <X class="size-4 text-destructive" aria-hidden="true" />
                <span class="flex-1">{{ exclusion.second_name }}</span>
                <Form
                    v-bind="
                        ExclusionController.destroy.form([
                            groupId,
                            exclusion.id,
                        ])
                    "
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        variant="ghost"
                        size="icon"
                        class="rounded-full"
                        :disabled="processing"
                        :aria-label="
                            $t(
                                'Remove the exclusion between :first and :second',
                                {
                                    first: exclusion.first_name,
                                    second: exclusion.second_name,
                                },
                            )
                        "
                    >
                        <X />
                    </Button>
                </Form>
            </li>
        </ul>

        <Form
            v-bind="ExclusionController.store.form(groupId)"
            reset-on-success
            :options="{ preserveScroll: true }"
            class="grid gap-2 sm:grid-cols-[1fr_1fr_auto]"
            v-slot="{ errors, processing }"
        >
            <Select name="first_membership_id">
                <SelectTrigger class="w-full" :aria-label="$t('First person')">
                    <SelectValue :placeholder="$t('First person')" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="member in members"
                        :key="member.id"
                        :value="String(member.id)"
                    >
                        {{ member.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <Select name="second_membership_id">
                <SelectTrigger class="w-full" :aria-label="$t('Second person')">
                    <SelectValue :placeholder="$t('Second person')" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="member in members"
                        :key="member.id"
                        :value="String(member.id)"
                    >
                        {{ member.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <Button type="submit" variant="secondary" :disabled="processing">
                {{ $t('Keep apart') }}
            </Button>
            <InputError
                class="sm:col-span-3"
                :message="
                    errors.first_membership_id ?? errors.second_membership_id
                "
            />
        </Form>
    </section>
</template>
