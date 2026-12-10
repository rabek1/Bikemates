<?php
namespace App\Policies;
use App\Models\{Listing, User};

class ListingPolicy
{
    /** BR-1: only the listing owner or an administrator may modify a listing. */
    public function update(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || $listing->bike->owner_id === $user->id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $this->update($user, $listing);
    }
}
