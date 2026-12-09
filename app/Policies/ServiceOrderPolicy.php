<?php

namespace App\Policies;

use App\Models\ServiceOrder;
use App\Models\User;

class ServiceOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_ADMIN,
            User::ROLE_KASIR,
            User::ROLE_MEKANIK,
            User::ROLE_PELANGGAN,
        ]);
    }

    public function view(User $user, ServiceOrder $serviceOrder): bool
    {
        if ($user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR])) {
            return true;
        }

        if ($user->isMekanik()) {
            $mechanicId = $user->mechanic?->id;

            return $serviceOrder->mechanic_id === null || $serviceOrder->mechanic_id === $mechanicId;
        }

        if ($user->isPelanggan()) {
            return $user->customer && $serviceOrder->customer_id === $user->customer->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR]);
    }

    public function update(User $user, ServiceOrder $serviceOrder): bool
    {
        if ($user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR])) {
            return true;
        }

        if ($user->isMekanik()) {
            $mechanicId = $user->mechanic?->id;

            return $serviceOrder->mechanic_id === null || $serviceOrder->mechanic_id === $mechanicId;
        }

        return false;
    }

    public function cancel(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR])
            && ! $serviceOrder->isPaid()
            && $serviceOrder->status !== ServiceOrder::STATUS_DIBATALKAN;
    }

    public function pay(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR])
            && $serviceOrder->status !== ServiceOrder::STATUS_DIBATALKAN;
    }

    public function printReceipt(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->hasRole([User::ROLE_ADMIN, User::ROLE_KASIR]);
    }
}
