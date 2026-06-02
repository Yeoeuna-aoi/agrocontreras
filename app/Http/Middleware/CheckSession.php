<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('token')) {
            return redirect()->route('login.form')
                             ->with('error', 'Debes iniciar sesión primero.');
        }

        return $next($request);
    }
}
