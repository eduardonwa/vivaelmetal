<?php

namespace App\Policies;

use App\Models\GuestbookEntry;
use App\Models\User;

class GuestbookEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isWebmaster($user);
    }

    public function view(User $user, GuestbookEntry $entry): bool
    {
        return $this->isWebmaster($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, GuestbookEntry $entry): bool
    {
        return $this->isWebmaster($user) && ! $entry->is_private;
    }

    public function delete(User $user, GuestbookEntry $entry): bool
    {
        return $this->isWebmaster($user);
    }

    private function isWebmaster(User $user): bool
    {
        return $user->email === config('admin.email');
    }
}
