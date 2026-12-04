<?php

namespace App\Http\Requests;

use App\Concerns\GroupValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\In;

class StoreGroupRequest extends FormRequest
{
    use GroupValidationRules;

    /**
     * @return array<string, array<int, In|ValidationRule|string>>
     */
    public function rules(): array
    {
        $rules = $this->groupRules();
        $rules['gift_date'][] = 'after_or_equal:today';

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'gift_date.after_or_equal' => __('The gift day cannot be in the past.'),
        ];
    }
}
