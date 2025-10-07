<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/')->
                with('error', 'Debe iniciar sesión para acceder a esta sección');
        }

        $user = Auth::user();
        
        if ($user->role->nombre != $role) {
            return redirect()->route('dashboard')
                ->with('error', 'No tiene permisos para acceder a esta sección');
        }

        return $next($request);
    }
}