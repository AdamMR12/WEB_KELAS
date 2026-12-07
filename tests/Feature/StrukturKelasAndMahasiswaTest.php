<?php

namespace Tests\Feature;

use App\Models\Jadwal\Dosen;
use App\Models\Kelas;
use App\Models\KelasDosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StrukturKelasAndMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_kelas_with_dosen_and_mahasiswa_with_cv_and_domisili(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('level', User::LEVEL_ADMIN)->firstOrFail();

        // 1. Admin membuat kelas baru dengan dosen wali baru
        $this->actingAs($admin)
            ->post(route('kelas.store'), [
                'ID_Kelas'        => 'SI2B',
                'Nama_Kelas'      => 'SI 2B',
                'Program_Studi'   => 'D-III Sistem Informasi',
                'Angkatan'        => 2026,
                'nama_dosen_baru' => 'Dr. Andi Wijaya, M.Kom.',
                'nip_dosen_baru'  => '198001012005011001',
            ])
            ->assertRedirect(route('kelas.index'));

        $kelas = Kelas::findOrFail('SI2B');
        $this->assertNotNull($kelas->id_dosen);
        $this->assertSame('Dr. Andi Wijaya, M.Kom.', $kelas->dosen->nama);

        // 2. Admin menambah mahasiswa tanpa Tanggal_Lahir (memastikan nullable) serta mengisi domisili & CV
        $cvFile = UploadedFile::fake()->create('cv-siti.pdf', 150, 'application/pdf');
        $fotoFile = UploadedFile::fake()->image('siti.jpg', 200, 200);

        $this->actingAs($admin)
            ->post(route('mahasiswa.store'), [
                'NIM'             => '10112999',
                'Nama_Mahasiswa'  => 'Siti Aminah',
                'Alamat_Domisili' => 'Jl. Otto Iskandardinata No. 45, Subang',
                'ID_Kelas'        => 'SI2B',
                'Foto'            => $fotoFile,
                'CV'              => $cvFile,
            ])
            ->assertRedirect(route('mahasiswa.index'));

        $mhs = Mahasiswa::findOrFail('10112999');
        $this->assertNull($mhs->Tanggal_Lahir);
        $this->assertSame('Jl. Otto Iskandardinata No. 45, Subang', $mhs->Alamat_Domisili);
        $this->assertNotNull($mhs->CV);
        Storage::disk('public')->assertExists($mhs->Foto);
        Storage::disk('public')->assertExists($mhs->CV);

        // 3. Detail Profil Kelas menampilkan dosen wali, alamat domisili, dan CV mahasiswa
        $this->actingAs($admin)
            ->get(route('kelas.show', 'SI2B'))
            ->assertOk()
            ->assertSee('Dr. Andi Wijaya, M.Kom.')
            ->assertSee('Siti Aminah')
            ->assertSee('Jl. Otto Iskandardinata No. 45, Subang')
            ->assertSee('Lihat CV');

        // 4. Detail Mahasiswa menampilkan domisili dan CV
        $this->actingAs($admin)
            ->get(route('mahasiswa.show', '10112999'))
            ->assertOk()
            ->assertSee('Jl. Otto Iskandardinata No. 45, Subang')
            ->assertSee('Lihat / Unduh CV');

        // 5. Admin menghapus mahasiswa -> file Foto & CV ikut terhapus
        $fotoPath = $mhs->Foto;
        $cvPath = $mhs->CV;

        $this->actingAs($admin)
            ->delete(route('mahasiswa.destroy', '10112999'))
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseMissing('mahasiswa', ['NIM' => '10112999']);
        Storage::disk('public')->assertMissing($fotoPath);
        Storage::disk('public')->assertMissing($cvPath);
    }

    public function test_admin_can_assign_update_and_delete_dosen_pengampu_in_struktur_kelas_and_user_can_view(): void
    {
        $this->seed();

        $admin = User::where('level', User::LEVEL_ADMIN)->firstOrFail();
        $user  = User::where('level', User::LEVEL_USER)->firstOrFail();

        // User biasa tidak boleh memodifikasi dosen pengampu
        $this->actingAs($user)
            ->post(route('struktur-kelas.dosen.store'), [
                'ID_Kelas'   => 'K001',
                'nama_dosen' => 'Dosen Ilegal',
            ])
            ->assertForbidden();

        // Admin menambahkan dosen pengampu baru dan menjadikannya dosen wali
        $this->actingAs($admin)
            ->post(route('struktur-kelas.dosen.store'), [
                'ID_Kelas'    => 'K001',
                'nama_dosen'  => 'Ibu Ratna Sari, M.T.',
                'nip_dosen'   => '198505102010122003',
                'peran'       => 'Dosen Pengampu',
                'mata_kuliah' => 'Basis Data',
                'set_as_wali' => '1',
            ])
            ->assertRedirect(route('struktur-kelas.index', ['kelas' => 'K001']));

        $dosen = Dosen::where('nama', 'Ibu Ratna Sari, M.T.')->firstOrFail();
        $kelas = Kelas::findOrFail('K001');
        $this->assertSame($dosen->id_dosen, $kelas->id_dosen);

        $kelasDosen = KelasDosen::where('ID_Kelas', 'K001')
            ->where('id_dosen', $dosen->id_dosen)
            ->firstOrFail();

        // User biasa bisa melihat nama dosen pengampu & wali di Struktur Kelas
        $this->actingAs($user)
            ->get(route('struktur-kelas.index', ['kelas' => 'K001']))
            ->assertOk()
            ->assertSee('Ibu Ratna Sari, M.T.')
            ->assertSee('Basis Data')
            ->assertSee('198505102010122003');

        // Admin memperbarui peran & mata kuliah dosen pengampu
        $this->actingAs($admin)
            ->put(route('struktur-kelas.dosen.update', $kelasDosen), [
                'peran'       => 'Dosen Pembimbing Akademik',
                'mata_kuliah' => 'Basis Data Lanjut',
            ])
            ->assertRedirect(route('struktur-kelas.index', ['kelas' => 'K001']));

        $kelasDosen->refresh();
        $this->assertSame('Dosen Pembimbing Akademik', $kelasDosen->peran);
        $this->assertSame('Basis Data Lanjut', $kelasDosen->mata_kuliah);

        // Admin menghapus dosen pengampu dari struktur kelas
        $this->actingAs($admin)
            ->delete(route('struktur-kelas.dosen.destroy', $kelasDosen))
            ->assertRedirect(route('struktur-kelas.index', ['kelas' => 'K001']));

        $this->assertDatabaseMissing('kelas_dosen', ['id' => $kelasDosen->id]);
    }
}
