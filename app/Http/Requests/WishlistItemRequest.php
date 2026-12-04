<?php

namespace App\Http\Requests;

use App\Models\Group;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WishlistItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Group $group */
        $group = $this->route('group');

        return $this->user()->can('editWishlist', $group);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'url' => ['nullable', 'url:http,https', 'max:2048'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array{title: string, url: string|null, note: string|null}
     */
    public function itemAttributes(): array
    {
        return [
            'title' => $this->string('title')->trim()->toString(),
            'url' => $this->filled('url') ? $this->string('url')->trim()->toString() : null,
            'note' => $this->filled('note') ? $this->string('note')->trim()->toString() : null,
        ];
    }
}
