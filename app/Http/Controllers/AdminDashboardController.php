<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Pengambilan;
use App\Models\PetugasProfile;
use App\Models\Piket;
use App\Models\PiketSwapRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $editPetugasId = $request->query('edit_petugas');
        $editingPetugas = $editPetugasId
            ? User::query()->where('role', 'petugas')->with('piket')->find($editPetugasId)
            : null;

        return view('admin.dashboard', [
            'jumlahPetugas' => User::query()->where('role', 'petugas')->count(),
            'jumlahJadwal' => Piket::query()->count(),
            'jadwalBelumDiatur' => Piket::query()->whereNull('user_id')->count(),
            'jadwalTanpaWaktu' => Piket::query()->whereNull('waktu_pengambilan')->count(),
            'permintaanMenunggu' => PiketSwapRequest::query()->where('status', 'pending')->count(),
            'petugas' => User::query()
                ->where('role', 'petugas')
                ->with('piket')
                ->orderBy('name')
                ->get(),
            'jadwalTersedia' => Piket::query()->whereNull('user_id')->orderBy('hari')->orderBy('nama')->get(),
            'editingPetugas' => $editingPetugas,
            'items' => Item::query()->orderBy('kode_item')->get(),
            'pengambilanTerbaru' => Pengambilan::query()->with(['piket.item', 'user'])->latest('id')->take(8)->get(),
        ]);
    }

    public function storePetugas(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nim' => ['nullable', 'string', 'max:15', 'unique:users,nim'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'piket_id' => [
                'nullable',
                Rule::exists('pikets', 'id')->whereNull('user_id'),
            ],
        ]);

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'nim' => $data['nim'] ?? null,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'petugas',
            ]);

            PetugasProfile::firstOrCreate(
                ['user_id' => $user->id],
                ['semester_aktif' => 3]
            );

            if (! empty($data['piket_id'])) {
                Piket::query()->whereKey($data['piket_id'])->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('admin.dashboard')->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function updatePetugas(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'petugas', 404);

        $data = $request->validate([
            'nim' => ['nullable', 'string', 'max:15', Rule::unique('users', 'nim')->ignore($user->id)],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $payload = [
            'nim' => $data['nim'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.dashboard')->with('success', 'Data akun petugas berhasil diperbarui.');
    }

    public function destroyPetugas(User $user): RedirectResponse
    {
        abort_unless($user->role === 'petugas', 404);

        DB::transaction(function () use ($user): void {
            Piket::query()->where('user_id', $user->id)->update(['user_id' => null]);
            $user->delete();
        });

        return redirect()->route('admin.dashboard')->with('success', 'Akun petugas berhasil dihapus.');
    }
}
