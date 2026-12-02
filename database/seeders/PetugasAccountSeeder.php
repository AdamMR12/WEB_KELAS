<?php

namespace Database\Seeders;

use App\Models\JadwalHapusPapanTulis;
use App\Models\PetugasProfile;
use App\Models\Piket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PetugasAccountSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            Piket::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->each(function (Piket $piket): void {
                    if ($piket->user_id !== null) {
                        return;
                    }

                    $firstName = Str::slug(Str::before(trim($piket->nama), ' '), '');
                    $firstName = $firstName !== '' ? $firstName : 'petugas';
                    $absen = $piket->nomor_absen ?? $piket->id;
                    $emailBase = $firstName.$absen;
                    $email = $emailBase.'@piketku.test';
                    $user = User::query()->where('email', $email)->first();

                    if ($user && ($user->role !== 'petugas' || $user->piket()->exists())) {
                        $email = $emailBase.'.'.$piket->id.'@piketku.test';
                        $user = User::query()->where('email', $email)->first();
                    }

                    if ($user && ($user->role !== 'petugas' || $user->piket()->exists())) {
                        throw new RuntimeException("Cannot create a petugas account for schedule {$piket->id}.");
                    }

                    $user ??= User::query()->create([
                        'name' => $piket->nama,
                        'email' => $email,
                        'password' => 'petugas123',
                        'role' => 'petugas',
                    ]);

                    PetugasProfile::firstOrCreate(
                        ['user_id' => $user->id],
                        ['semester_aktif' => 3]
                    );

                    $piket->user()->associate($user);
                    $piket->save();

                    if ($piket->tugas === 'Menghapus papan tulis') {
                        JadwalHapusPapanTulis::firstOrCreate(
                            [
                                'user_id' => $user->id,
                                'hari' => $piket->hari,
                            ],
                            [
                                'tanggal' => now()->toDateString(),
                                'status_hapus' => 'belum',
                            ]
                        );
                    }
                });
        });
    }
}
