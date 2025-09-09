<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReservationPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Reservation $reservation)
    {
        return $user->id === $reservation->user_id || $user->role === 'Admin';
    }

    public function update(User $user, Reservation $reservation)
    {
        return $user->id === $reservation->user_id || $user->role === 'Admin';
    }

    public function delete(User $user, Reservation $reservation)
    {
        return $user->id === $reservation->user_id || $user->role === 'Admin';
    }
}
