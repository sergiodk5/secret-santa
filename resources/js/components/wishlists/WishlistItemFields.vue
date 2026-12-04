<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { WishlistItem } from '@/types';

const props = defineProps<{
    errors: Record<string, string>;
    item?: WishlistItem;
    idPrefix: string;
}>();
</script>

<template>
    <div class="grid gap-4">
        <div class="grid gap-2">
            <Label :for="`${idPrefix}-title`">{{
                $t('What would you like?')
            }}</Label>
            <Input
                :id="`${idPrefix}-title`"
                name="title"
                required
                maxlength="150"
                :default-value="props.item?.title"
                :placeholder="$t('A cosy wool scarf')"
            />
            <InputError :message="errors.title" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label :for="`${idPrefix}-url`">
                    {{ $t('Link') }}
                    <span class="font-normal text-muted-foreground">{{
                        $t('(optional)')
                    }}</span>
                </Label>
                <Input
                    :id="`${idPrefix}-url`"
                    name="url"
                    type="url"
                    maxlength="2048"
                    :default-value="props.item?.url ?? undefined"
                    placeholder="https://"
                />
                <InputError :message="errors.url" />
            </div>
            <div class="grid gap-2">
                <Label :for="`${idPrefix}-note`">
                    {{ $t('Note') }}
                    <span class="font-normal text-muted-foreground">{{
                        $t('(optional)')
                    }}</span>
                </Label>
                <Input
                    :id="`${idPrefix}-note`"
                    name="note"
                    maxlength="500"
                    :default-value="props.item?.note ?? undefined"
                    :placeholder="$t('Size, colour, anything')"
                />
                <InputError :message="errors.note" />
            </div>
        </div>
    </div>
</template>
