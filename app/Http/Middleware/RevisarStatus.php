<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class RevisarStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // revisa que el usuario este y que el campo status este en 1
        if (auth()->check() && (auth()->user()->status == 0)) {
            Auth::logout(); // sacarlo
            $request->session()->invalidate(); // invalidar sesion
            $request->session()->regenerateToken();
            return redirect()->route(route: 'login')->with(key: 'error', value: 'Este Usuario A Concluido el Registro');
        }
        return $next($request);
    }
}
