<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        if (Auth::user()->role === 'admin_principal') {
            return $next($request);
        }

        // Si ce n'est pas un admin, rediriger vers le dashboard par défaut
        return redirect('/dashboard')->with('error', 'Accès non autorisé.');
    }
}