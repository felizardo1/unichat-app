<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
     public function handle(Request $request, Closure $next, string $role)
    {
        // Se não está autenticado, vai para o login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Se o role não corresponde, vai para o seu dashboard
        if (Auth::user()->role !== $role) {
            if (Auth::user()->isAdmin()) {
                return redirect('/admin/dashboard');
            }
            return redirect('/student/chat');
        }

        // Tudo certo, deixa passar
        return $next($request);
    }
}
