<?php

namespace Tests\Feature;

use App\Models\Jadwal\AgendaCategory;
use App\Models\Jadwal\AgendaNonAkademik;
use App\Models\Jadwal\AgendaStatus;
use App\Models\Jadwal\Dosen;
use App\Models\Jadwal\JadwalAgenda;
use App\Models\Jadwal\JadwalMk;
use App\Models\Jadwal\MataKuliah;
use App\Models\Jadwal\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_view_jadwal_and_agenda_but_cannot_mutate(): void
    {
        $this->seed();
        $mahasiswa = User::where('level', User::LEVEL_USER)->firstOrFail();

        $mk = MataKuliah::create(['kode_mk' => 'SI201', 'nama_mk' => 'Pemrograman Web', 'sks' => 3]);
        $dosen = Dosen::create(['nama' => 'Pak Hendra, M.Kom.', 'nip' => null]);
        $ruang = Ruangan::create(['nama_ruangan' => 'Lab Komputer 3']);

        JadwalMk::create([
            'id_mk' => $mk->id_mk,
            'id_dosen' => $dosen->id_dosen,
            'id_ruangan' => $ruang->id_ruangan,
            'hari' => 'Rabu',
            'tanggal' => '2026-11-25',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'tipe_sks' => 'Teori & Praktek',
            'jenis' => 'Mata Kuliah Wajib',
            'warna_bg' => 'lime',
            'is_pengganti' => false,
        ]);

        $agendaMaster = AgendaNonAkademik::create([
            'nama_agenda' => 'Rapat Koordinasi Kelas',
            'kategori' => AgendaCategory::firstOrFail()->kode,
            'status' => AgendaStatus::firstOrFail()->nama,
            'koordinator' => 'Ketua Kelas',
        ]);
        JadwalAgenda::create([
            'id_agenda' => $agendaMaster->id_agenda,
            'id_ruangan' => $ruang->id_ruangan,
            'tanggal' => '2026-11-25',
            'tanggal_display' => 'Rabu, 25 Nov 2026',
            'jam_mulai' => '15:00:00',
            'waktu_label' => '15:00 WIB',
        ]);

        $this->actingAs($mahasiswa)
            ->get('/jadwal?tanggal=2026-11-25')
            ->assertOk()
            ->assertSee('Pemrograman Web')
            ->assertDontSee('(NIP:')
            ->assertDontSee('Tambah Jadwal');

        $this->actingAs($mahasiswa)
            ->get('/agenda')
            ->assertOk()
            ->assertSee('Rapat Koordinasi Kelas');

        $this->actingAs($mahasiswa)
            ->get('/jadwal/create')
            ->assertForbidden();
    }

    public function test_admin_can_create_and_delete_jadwal_and_agenda_with_erd_relations(): void
    {
        $this->seed();
        $admin = User::where('level', User::LEVEL_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->post('/jadwal', [
                'kode_mk' => 'SI301',
                'nama_matakuliah' => 'Keamanan Siber',
                'sks' => 3,
                'tipe_sks' => 'Teori & Praktek',
                'hari' => 'Kamis',
                'tanggal' => '2026-11-26',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'ruang' => 'Lab Keamanan 1',
                'dosen' => 'Pak Budi Santoso, M.Kom.',
                'nip' => '',
                'jenis' => 'Mata Kuliah Wajib',
                'warna_bg' => 'emerald',
                'is_pengganti' => 0,
            ])
            ->assertRedirect(route('jadwal.index', ['tanggal' => '2026-11-26']));

        $jadwal = JadwalMk::whereHas('mataKuliah', fn ($q) => $q->where('nama_mk', 'Keamanan Siber'))->firstOrFail();
        $this->assertSame('SI301', $jadwal->kode_mk);
        $this->assertSame('Teori & Praktek', $jadwal->tipe_sks);
        $this->assertSame('Lab Keamanan 1', $jadwal->ruang);
        $this->assertSame('Pak Budi Santoso, M.Kom.', $jadwal->dosen);
        $this->assertNull($jadwal->dosenPengampu->nip);
        $this->assertSame('', $jadwal->nip_dosen);

        $mk = $jadwal->mataKuliah;
        $dosen = $jadwal->dosenPengampu;

        $this->actingAs($admin)
            ->delete(route('jadwal.destroy', $jadwal))
            ->assertRedirect();

        $this->assertDatabaseMissing('jadwal_mk', ['id_jadwal' => $jadwal->id_jadwal]);

        $this->actingAs($admin)
            ->delete(route('jadwal.mk.destroy', $mk))
            ->assertRedirect();
        $this->assertDatabaseMissing('mata_kuliah', ['id_mk' => $mk->id_mk]);

        $this->actingAs($admin)
            ->delete(route('jadwal.dosen.destroy', $dosen))
            ->assertRedirect();
        $this->assertDatabaseMissing('dosen', ['id_dosen' => $dosen->id_dosen]);

        $catKode = AgendaCategory::firstOrFail()->kode;
        $statusNama = AgendaStatus::firstOrFail()->nama;

        $this->actingAs($admin)
            ->post('/agenda', [
                'jenis_agenda' => 'NON_AKADEMIK',
                'judul' => 'Kumpul Kelas SI-2A',
                'kategori' => $catKode,
                'status' => $statusNama,
                'tanggal_mulai' => '2026-11-28',
                'waktu' => '16:00 WIB',
                'lokasi' => 'Ruang Teori 201',
                'koordinator' => 'Ketua Kelas',
            ])
            ->assertRedirect(route('agenda.index', ['jenis' => 'NON_AKADEMIK']));

        $agenda = JadwalAgenda::whereHas('agendaNonAkademik', fn ($q) => $q->where('nama_agenda', 'Kumpul Kelas SI-2A'))->firstOrFail();
        $this->assertSame('Ruang Teori 201', $agenda->lokasi);

        $this->actingAs($admin)
            ->delete(route('agenda.destroy', $agenda))
            ->assertRedirect();

        $this->assertDatabaseMissing('jadwal_agenda', ['id_jadwal' => $agenda->id_jadwal]);
    }

    public function test_create_forms_use_dmy_date_format_no_prefilled_times_and_no_pilih_on_room(): void
    {
        $this->seed();
        $admin = User::where('level', User::LEVEL_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get('/jadwal/create?tanggal=2026-11-26')
            ->assertOk()
            ->assertSee('value="26/11/2026"', false)
            ->assertDontSee('value="08:00"', false)
            ->assertDontSee('value="10:00"', false)
            ->assertDontSee('Pilih atau ketik ruangan');

        $this->actingAs($admin)
            ->get('/agenda/create')
            ->assertOk()
            ->assertDontSee('value="15:30 WIB"', false)
            ->assertDontSee('Pilih atau ketik lokasi');

        $this->actingAs($admin)
            ->post('/jadwal', [
                'kode_mk' => 'SI302',
                'nama_matakuliah' => 'Jaringan Komputer',
                'sks' => 3,
                'tipe_sks' => 'Teori',
                'hari' => 'Jumat',
                'tanggal' => '27/11/2026',
                'jam_mulai' => '09:00',
                'jam_selesai' => '11:00',
                'ruang' => 'Lab Jaringan 2',
                'dosen' => 'Bu Sari, M.Kom.',
                'jenis' => 'Mata Kuliah Wajib',
                'warna_bg' => 'cyan',
            ])
            ->assertRedirect(route('jadwal.index', ['tanggal' => '2026-11-27']));

        $catKode = AgendaCategory::firstOrFail()->kode;
        $statusNama = AgendaStatus::firstOrFail()->nama;

        $this->actingAs($admin)
            ->post('/agenda', [
                'jenis_agenda' => 'NON_AKADEMIK',
                'judul' => 'Seminar Teknologi',
                'kategori' => $catKode,
                'status' => $statusNama,
                'tanggal_mulai' => '28/11/2026',
                'tanggal_selesai' => '29/11/2026',
                'waktu' => '13:00 WIB',
                'lokasi' => 'Aula Utama',
            ])
            ->assertRedirect(route('agenda.index', ['jenis' => 'NON_AKADEMIK']));

        $agenda = JadwalAgenda::whereHas('agendaNonAkademik', fn ($q) => $q->where('nama_agenda', 'Seminar Teknologi'))->firstOrFail();
        $this->assertSame('2026-11-28', $agenda->tanggal->format('Y-m-d'));
        $this->assertSame('2026-11-29', $agenda->tanggal_selesai->format('Y-m-d'));
    }

    public function test_admin_can_create_and_filter_akademik_and_non_akademik_agendas(): void
    {
        $this->seed();
        $admin = User::where('level', User::LEVEL_ADMIN)->firstOrFail();
        $catKode = AgendaCategory::firstOrFail()->kode;
        $statusNama = AgendaStatus::firstOrFail()->nama;

        $this->actingAs($admin)
            ->post('/agenda', [
                'jenis_agenda' => 'AKADEMIK',
                'judul' => 'UAS Semester Ganjil',
                'status' => $statusNama,
                'tanggal_mulai' => '14/12/2026',
                'tanggal_selesai' => '23/12/2026',
                'sumber' => 'Kalender Akademik Kampus',
            ])
            ->assertRedirect(route('agenda.index', ['jenis' => 'AKADEMIK']));

        $this->actingAs($admin)
            ->post('/agenda', [
                'jenis_agenda' => 'NON_AKADEMIK',
                'judul' => 'Rapat Himpunan',
                'kategori' => $catKode,
                'status' => $statusNama,
                'tanggal_mulai' => '10/12/2026',
                'waktu' => '15:30 WIB',
                'lokasi' => 'Ruang Sidang',
            ])
            ->assertRedirect(route('agenda.index', ['jenis' => 'NON_AKADEMIK']));

        $this->actingAs($admin)
            ->get('/agenda')
            ->assertOk()
            ->assertSee('UAS Semester Ganjil')
            ->assertSee('Rapat Himpunan')
            ->assertSee('Semua Agenda (2)')
            ->assertSee('Akademik (1)')
            ->assertSee('Non-Akademik (1)');

        $this->actingAs($admin)
            ->get('/agenda?jenis=AKADEMIK')
            ->assertOk()
            ->assertViewHas('agendas', fn ($agendas) => $agendas->pluck('judul')->all() === ['UAS Semester Ganjil']);

        $this->actingAs($admin)
            ->get('/agenda?jenis=NON_AKADEMIK')
            ->assertOk()
            ->assertViewHas('agendas', fn ($agendas) => $agendas->pluck('judul')->all() === ['Rapat Himpunan']);
    }
}
