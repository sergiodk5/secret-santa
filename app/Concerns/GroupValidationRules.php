<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

trait GroupValidationRules
{
    /**
     * @return array<string, array<int, In|ValidationRule|string>>
     */
    protected function groupRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'budget' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:100000'],
            'budget_currency' => ['required', Rule::in(config('app.supported_currencies'))],
            'gift_date' => ['nullable', 'date'],
            'locale' => ['required', Rule::in(config('app.supported_locales'))],
        ];
    }

    /**
     * @return array{name: string, budget_amount: int, budget_currency: string, gift_date: string|null, locale: string}
     */
    public function groupAttributes(): array
    {
        return [
            'name' => $this->string('name')->trim()->toString(),
            'budget_amount' => (int) round($this->float('budget') * 100),
            'budget_currency' => $this->string('budget_currency')->toString(),
            'gift_date' => $this->input('gift_date') ?: null,
            'locale' => $this->string('locale')->toString(),
        ];
    }
}
