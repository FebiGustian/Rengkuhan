<?php

namespace App\Http\Middleware;

use App\Models\Mandala;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  $requiredRole  (volunteer|pengurus|admin)
     */
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $authId = session('auth_id');
        $authRole = session('auth_role');

        if (! $authId || ! $authRole) {
            return redirect('/login/'.($requiredRole === 'volunteer' ? 'volunteer' : 'mandala'))
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        if ($requiredRole === 'mandala' || $requiredRole === 'pengurus' || $requiredRole === 'admin') {
            if ($authRole !== 'mandala') {
                abort(403, 'Akses khusus Mandala.');
            }

            if (! Mandala::find($authId)?->bolehMasuk()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login/mandala')
                    ->withErrors(['login' => 'Akun Mandala kamu sedang nonaktif. Hubungi Mandala lain untuk mengaktifkannya kembali.']);
            }
        } elseif ($requiredRole === 'volunteer') {
            if ($authRole !== 'volunteer') {
                abort(403, 'Akses khusus Volunteer.');
            }
        }

        return $next($request);
    }
}
