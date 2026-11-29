<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\DeliveryDocument;
use App\Models\User;

class TimDistribusiPolicy
{
    public function updateDelivery(User $user): bool
    {
        return $user->role === UserRole::TIM_DISTRIBUSI && $user->is_active;
    }

    public function printWaybill(User $user): bool
    {
        return $user->is_active && in_array($user->role, [
            UserRole::TIM_DISTRIBUSI,
            UserRole::ASISTEN_LAPANGAN,
            UserRole::KEPALA_DAPUR,
            UserRole::ADMIN,
        ], true);
    }

    public function downloadDocument(User $user, DeliveryDocument $document): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->role === UserRole::GURU_PIC) {
            return $user->location_id !== null
                && $document->deliveryRoute?->location_id === $user->location_id;
        }

        return in_array($user->role, [
            UserRole::TIM_DISTRIBUSI,
            UserRole::ASISTEN_LAPANGAN,
            UserRole::KEPALA_DAPUR,
            UserRole::ADMIN,
        ], true);
    }
}
