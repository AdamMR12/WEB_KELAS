<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->with('mahasiswa.kelas')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password'    => ['required', 'string', 'min:8'],
            'level'       => ['required', 'integer', 'in:' . User::LEVEL_ADMIN . ',' . User::LEVEL_USER],
            'auto_verify' => ['nullable', 'boolean'],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email (Gmail) wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email ini sudah terdaftar pada akun lain.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
        ]);

        $autoVerify = $request->boolean('auto_verify');

        $user = User::forceCreate([
            'name'              => trim($data['name']),
            'email'             => strtolower(trim($data['email'])),
            'password'          => Hash::make($data['password']),
            'level'             => (int) $data['level'],
            'is_active'         => true,
            'email_verified_at' => $autoVerify ? now() : null,
        ]);

        if (! $autoVerify) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with(
            'success',
            $autoVerify
                ? "Akun {$user->name} ({$user->email}) berhasil dibuat dan langsung aktif."
                : "Akun {$user->name} ({$user->email}) berhasil dibuat. Link verifikasi dikirim ke Gmail."
        );
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with(
            'success',
            $user->is_active
                ? "Akun {$user->name} diaktifkan kembali."
                : "Akun {$user->name} dinonaktifkan."
        );
    }

    public function verifyEmail(User $user): RedirectResponse
    {
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return back()->with('success', "Email {$user->email} ditandai terverifikasi.");
    }
}
