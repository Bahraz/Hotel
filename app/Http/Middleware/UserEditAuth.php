<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserEditAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dd($request);
        $user = Auth::user();
        if (! $user) {
            abort(403, "Użytkonik niezalogowany");
        }
        // dd($user);
        if (! $user->isAdmin() && $user->user_id != $request->route('id')) {
            abort(403, "Brak uprawnień do aktualizacji");
        }
        return $next($request);
    }
}
