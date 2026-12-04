<x-mail::message>
# {{ __('You are invited!') }}

{{ __(':inviter invited you to the Secret Santa group “:group”.', ['inviter' => $inviterName, 'group' => $groupName]) }}

{{ __('Everyone writes a wishlist, then names are drawn. You will buy one gift for one person, and only you will know who.') }}

- {{ __('Budget: :budget', ['budget' => $budget]) }}
@if ($giftDate)
- {{ __('Gift day: :date', ['date' => $giftDate]) }}
@endif

<x-mail::button :url="$acceptUrl" color="error">
{{ __('Join the group') }}
</x-mail::button>

{{ __('This invitation is valid until :date.', ['date' => $expiresOn]) }}

{{ __('Merry Christmas,') }}<br>
{{ config('app.name') }}
</x-mail::message>
