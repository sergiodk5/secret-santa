<?php

namespace App\Http\Requests;

use App\Concerns\GroupValidationRules;
use App\Models\Group;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\In;

class UpdateGroupRequest extends FormRequest
{
    use GroupValidationRules;

    public function authorize(): bool
    {
        /** @var Group $group */
        $group = $this->route('group');

        return $this->user()->can('update', $group);
    }

    /**
     * @return array<string, array<int, In|ValidationRule|string>>
     */
    public function rules(): array
    {
        return $this->groupRules();
    }
}
