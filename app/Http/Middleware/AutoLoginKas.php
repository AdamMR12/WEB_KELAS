<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Login otomatis untuk modul kas (tanpa halaman login).
 * Memilih akun admin bila ada, jika tidak memakai bendahara.
 */
class AutoLoginKas
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('kas')->check()) {
            $pengguna = Pengguna::where('role', Pengguna::ROLE_ADMIN)->first()
                ?? Pengguna::where('role', Pengguna::ROLE_BENDAHARA)->first();

            if (! $pengguna) {
                abort(503, 'Belum ada akun pengguna kas. Jalankan php artisan db:seed --class=KasSeeder terlebih dahulu.');
            }

            Auth::guard('kas')->login($pengguna);
        }

        Auth::shouldUse('kas');

        return $next($request);
    }
}
