<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { budgetInputValue } from '@/lib/format';
import type { GroupSummary } from '@/types';

const props = defineProps<{
    errors: Record<string, string>;
    currencies: string[];
    locales: string[];
    group?: GroupSummary;
}>();

const localeNames: Record<string, string> = {
    en: 'English',
    el: 'Ελληνικά',
};

const defaults = {
    name: props.group?.name ?? '',
    budget: props.group ? budgetInputValue(props.group.budget_amount) : '',
    currency: props.group?.budget_currency ?? props.currencies[0],
    giftDate: props.group?.gift_date ?? '',
    locale: props.group?.locale ?? props.locales[0],
};
</script>

<template>
    <div class="grid gap-5">
        <div class="grid gap-2">
            <Label for="group-name">{{ $t('Group name') }}</Label>
            <Input
                id="group-name"
                name="name"
                :default-value="defaults.name"
                required
                maxlength="100"
                :placeholder="$t('Family Christmas')"
            />
            <InputError :message="errors.name" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="group-budget">{{ $t('Budget per gift') }}</Label>
                <div class="flex gap-2">
                    <Input
                        id="group-budget"
                        name="budget"
                        type="number"
                        inputmode="decimal"
                        min="1"
                        step="0.01"
                        :default-value="defaults.budget"
                        required
                        placeholder="30"
                    />
                    <Select
                        name="budget_currency"
                        :default-value="defaults.currency"
                    >
                        <SelectTrigger
                            class="w-24"
                            :aria-label="$t('Currency')"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="currency in currencies"
                                :key="currency"
                                :value="currency"
                            >
                                {{ currency }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <InputError
                    :message="errors.budget || errors.budget_currency"
                />
            </div>

            <div class="grid gap-2">
                <Label for="group-gift-date">
                    {{ $t('Gift day') }}
                    <span class="font-normal text-muted-foreground">{{
                        $t('(optional)')
                    }}</span>
                </Label>
                <Input
                    id="group-gift-date"
                    name="gift_date"
                    type="date"
                    :default-value="defaults.giftDate"
                />
                <InputError :message="errors.gift_date" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="group-locale">{{
                $t('Language for invitations')
            }}</Label>
            <Select name="locale" :default-value="defaults.locale">
                <SelectTrigger id="group-locale" class="w-full">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="locale in locales"
                        :key="locale"
                        :value="locale"
                    >
                        {{ localeNames[locale] ?? locale }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="errors.locale" />
        </div>
    </div>
</template>
