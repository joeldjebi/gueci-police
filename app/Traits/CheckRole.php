<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait CheckRole
{
    protected function checkRole($roles)
    {
        if (!Auth::check()) {
            abort(403, 'Vous devez être connecté pour accéder à cette page.');
        }

        if (!in_array(Auth::user()->role, (array)$roles)) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }
    }
}
