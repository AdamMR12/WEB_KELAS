<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

class PiketContext
{
    public static function current(?Request $request = null): ?User
    {
        if (auth()->check()) {
            return auth()->user();
        }

        if ($request?->routeIs('admin.*')) {
            return self::admin();
        }

        return self::petugas($request);
    }

    public static function admin(): ?User
    {
        if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'admin')) {
            return auth()->user();
        }

        return User::query()->where('level', 1)->orWhere('role', 'admin')->orderBy('id')->first();
    }

    public static function petugas(?Request $request = null): ?User
    {
        if (auth()->check()) {
            return auth()->user();
        }

        $requestedId = $request?->query('petugas_id');
        if ($requestedId && $request->hasSession()) {
            $request->session()->put('piket_petugas_id', (int) $requestedId);
        }

        $sessionId = $request?->hasSession() ? $request->session()->get('piket_petugas_id') : null;
        if ($sessionId) {
            $selected = User::query()->where('role', 'petugas')->find($sessionId);
            if ($selected) {
                return $selected;
            }
        }

        return User::query()->where('role', 'petugas')->orderBy('id')->first();
    }
}
