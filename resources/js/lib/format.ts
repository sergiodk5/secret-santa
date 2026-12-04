import { getActiveLanguage } from 'laravel-vue-i18n';

export function formatBudget(amountInCents: number, currency: string): string {
    return new Intl.NumberFormat(getActiveLanguage(), {
        style: 'currency',
        currency,
        minimumFractionDigits: amountInCents % 100 === 0 ? 0 : 2,
    }).format(amountInCents / 100);
}

export function formatGiftDate(date: string): string {
    return new Intl.DateTimeFormat(getActiveLanguage(), {
        day: 'numeric',
        month: 'long',
    }).format(new Date(`${date}T00:00:00`));
}

export function budgetInputValue(amountInCents: number): string {
    return amountInCents % 100 === 0
        ? String(amountInCents / 100)
        : (amountInCents / 100).toFixed(2);
}
