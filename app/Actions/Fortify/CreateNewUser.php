<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Http\Controllers\InvitationController;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        $user->forceFill([
            'locale' => app()->getLocale(),
            'email_verified_at' => $this->openedInvitationFor($user) ? now() : null,
        ])->save();

        return $user;
    }

    private function openedInvitationFor(User $user): bool
    {
        $invitationId = session(InvitationController::SESSION_KEY);

        return $invitationId !== null
            && Invitation::query()->whereKey($invitationId)->first()?->isFor($user) === true;
    }
}
