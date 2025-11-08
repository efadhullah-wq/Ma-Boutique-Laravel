<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendeurMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userRole = Auth::user()->role;

        if ($userRole === 'vendeur' || $userRole === 'admin_principal') {
            return $next($request);
        }

        // Si ce n'est ni un vendeur, ni un admin
        return redirect('/dashboard')->with('error', 'Accès réservé aux vendeurs.');
    }
}