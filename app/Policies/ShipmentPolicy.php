<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /**
     * Admin has god-mode bypass
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Shipment $shipment): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return (int) $shipment->customer_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff() || $user->isAdmin();
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return $user->isStaff() || $user->isAdmin();
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin();
    }

    public function addTracking(User $user, Shipment $shipment): bool
    {
        return $user->isStaff() || $user->isAdmin();
    }

    public function manageExceptions(User $user, Shipment $shipment): bool
    {
        return $user->isStaff() || $user->isAdmin();
    }
}
