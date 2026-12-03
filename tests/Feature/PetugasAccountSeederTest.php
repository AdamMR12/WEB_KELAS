<?php

namespace Tests\Feature;

use App\Models\Piket;
use App\Models\User;
use Database\Seeders\PetugasAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PetugasAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_and_assigns_an_idempotent_petugas_account_for_each_schedule(): void
    {
        $piket = Piket::create([
            'nama' => 'Adam Muhammad Rizqy',
            'nomor_absen' => 2,
            'hari' => 'Senin',
            'tugas' => 'Mengambil proyektor',
        ]);

        $this->seed(PetugasAccountSeeder::class);

        $petugas = User::query()->where('email', 'adam2@piketku.test')->firstOrFail();
        $this->assertSame('petugas', $petugas->role);
        $this->assertSame($petugas->id, $piket->fresh()->user_id);
        $this->assertTrue(Hash::check('petugas123', $petugas->getAuthPassword()));

        $this->seed(PetugasAccountSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($petugas->id, $piket->fresh()->user_id);
        $this->assertTrue(Hash::check('petugas123', $petugas->fresh()->getAuthPassword()));
    }
}
