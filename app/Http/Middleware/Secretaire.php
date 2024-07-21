<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Secretaire
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()->groupe_id == 3 or Auth::user()->groupe_id == 2 or Auth::user()->groupe_id == 1) {
            return $next($request);
        }
        return back()->with('danger', "Vous n'êtes pas autorisisé(e) à éffectuer cette action ");
    }
}
