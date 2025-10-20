<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class CheckFrontendAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Verificar si hay un token en la cookie o sesión (simulado)
        if (!$request->hasCookie('frontend_token')) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}
