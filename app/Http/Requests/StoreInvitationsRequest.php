<?php

namespace App\Http\Requests;

use App\Models\Group;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreInvitationsRequest extends FormRequest
{
    public const int MAX_EMAILS = 30;

    public function authorize(): bool
    {
        /** @var Group $group */
        $group = $this->route('group');

        return $this->user()->can('invite', $group);
    }

    protected function prepareForValidation(): void
    {
        $emails = preg_split('/[\s,;]+/', $this->string('emails')->toString(), flags: PREG_SPLIT_NO_EMPTY) ?: [];

        $this->merge([
            'emails' => array_values(array_unique(array_map(fn (string $email) => Str::lower($email), $emails))),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'emails' => ['required', 'array', 'max:'.self::MAX_EMAILS],
            'emails.*' => ['email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'emails.required' => __('Add at least one email address.'),
            'emails.max' => __('You can invite up to :max people at a time.', ['max' => self::MAX_EMAILS]),
            'emails.*.email' => __('“:input” is not a valid email address.'),
        ];
    }

    /**
     * @return list<string>
     */
    public function emails(): array
    {
        return $this->validated('emails');
    }
}
