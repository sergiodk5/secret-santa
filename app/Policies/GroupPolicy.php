<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GroupPolicy
{
    public function view(User $user, Group $group): Response
    {
        return $group->hasMember($user)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user);
    }

    public function delete(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user);
    }

    public function invite(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user) && $group->isOpen();
    }

    public function removeMember(User $user, Group $group, Membership $membership): bool
    {
        return $group->isOwnedBy($user)
            && $group->isOpen()
            && $membership->group_id === $group->id
            && $membership->user_id !== $group->owner_id;
    }

    public function leave(User $user, Group $group): bool
    {
        return $group->isOpen()
            && ! $group->isOwnedBy($user)
            && $group->hasMember($user);
    }

    public function manageExclusions(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user) && $group->isOpen();
    }

    public function editWishlist(User $user, Group $group): bool
    {
        return $group->isOpen() && $group->hasMember($user);
    }

    public function draw(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user) && ! $group->isRevealed();
    }

    public function reveal(User $user, Group $group): bool
    {
        return $group->isOwnedBy($user) && $group->isDrawn();
    }

    public function viewAllAssignments(User $user, Group $group): bool
    {
        return $group->isRevealed() && $group->hasMember($user);
    }
}
