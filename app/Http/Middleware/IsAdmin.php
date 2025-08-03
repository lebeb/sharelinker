<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Option 1 : via le champ is_admin
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // Option 2 : via adresse email (exemple, décommente si besoin)
        // if (Auth::check() && in_array(Auth::user()->email, [
        //     'ton.email@entreprise.ch',
        //     'admin2@entreprise.ch',
        // ])) {
        //     return $next($request);
        // }

        abort(403);
    }
}
