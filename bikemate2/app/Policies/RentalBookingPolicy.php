<?php
namespace App\Policies;
use App\Models\{RentalBooking, User};

class RentalBookingPolicy
{
    /** Confirm / reject: the bike owner (rental provider) or an administrator. */
    public function manage(User $user, RentalBooking $booking): bool
    {
        return $user->isAdmin() || $booking->bike->owner_id === $user->id;
    }

    /** Cancel: the renter, the owner or an administrator. */
    public function cancel(User $user, RentalBooking $booking): bool
    {
        return $booking->renter_id === $user->id || $this->manage($user, $booking);
    }
}
