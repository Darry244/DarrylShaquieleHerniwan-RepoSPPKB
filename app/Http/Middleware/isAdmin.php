<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 'admin') {
            //Jika sudah login dan rolenya admin
            //return $next = memperbolehkan untuk melanjutkan akses ke halaman
            return $next($request);
        } else {
            //Jika bukan admin, dikemmbalikan ke home
            return redirect()->route('home');
        }

    }
}
