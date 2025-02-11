<?php

namespace App\Http\Middleware;

use App\Models\Renvoie as ModelsRenvoie;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Renvoie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $today = Carbon::today()->toDateString();
        $tomorow = Carbon::tomorrow()->toDateString();
        $dossiers = ModelsRenvoie::where('date_renvoie',$tomorow)->orWhere('date_renvoie',$today)->get();
        
        return $next($request);
    }
}
