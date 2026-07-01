<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Si l'utilisateur a le rôle 1, 2 ou 3, il peut accéder
        if ($user->role == 1 || $user->role == 2 || $user->role == 3) {
            return $next($request);
        }

        abort(403, 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
    }
}
