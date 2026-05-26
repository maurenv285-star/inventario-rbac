<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Movement;

class MovementPolicy
{
    // 👮 aprobar movimiento
    public function approve(User $user)
    {
        return $user->can('aprobar movimiento');
    }

    // 🚚 confirmar entrega
    public function confirm(User $user)
    {
        return $user->can('confirmar entrega');
    }

    // 📦 registrar movimiento (almacenista SOLO su almacén)
    public function store(User $user)
    {
        return $user->can('registrar movimiento');
    }
}