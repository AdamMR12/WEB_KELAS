<?php

namespace Tests\Feature;

use App\Models\Jadwal\AgendaAkademik;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class JadwalIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_renamed_migrations_leave_existing_schema_intact(): void
    {
        $renamedMigrations = [
            '2026_11_25_000001_create_jadwal_master_tables' => '2026_11_25_000001_create_jadwal_agenda_master_tables.php',
            '2026_11_25_000002_create_jadwal_transaksi_tables' => '2026_11_25_000002_create_jadwal_mk_agenda_tables.php',
            '2026_11_27_000001_make_dosen_nip_nullable' => '2026_11_27_000001_update_dosen_nip.php',
            '2026_12_02_000001_add_jenis_to_agenda_non_akademik_table' => '2026_12_02_000001_add_jenis_agenda_non_akademik.php',
        ];

        foreach ($renamedMigrations as $oldName => $newFile) {
            DB::table('migrations')->insert(['migration' => $oldName, 'batch' => 1]);
            $migration = require database_path('migrations/'.$newFile);
            $migration->up();
            $migration->down();
        }

        $this->assertTrue(Schema::hasTable('mata_kuliah'));
        $this->assertTrue(Schema::hasTable('jadwal_agenda'));
        $this->assertTrue(Schema::hasColumn('agenda_non_akademik', 'id_non_akademik'));
        $this->assertTrue(Schema::hasColumn('dosen', 'nip'));
    }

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
            'tempat' => 'Lab Komputer 3',
        ]);
        JadwalAgenda::create([
            'id_non_akademik' => $agendaMaster->id_non_akademik,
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

        $akademik = AgendaAkademik::where('nama_agenda', 'UAS Semester Ganjil')->firstOrFail();
        $this->assertSame('Kalender Akademik Kampus', $akademik->sumber);
        $this->assertDatabaseHas('jadwal_agenda', [
            'id_akademik' => $akademik->id_akademik,
            'id_non_akademik' => null,
        ]);
        $this->assertNotNull($akademik->id_ruangan);
        $this->assertDatabaseMissing('agenda_non_akademik', ['nama_agenda' => 'UAS Semester Ganjil']);
        $this->assertDatabaseHas('agenda_non_akademik', ['nama_agenda' => 'Rapat Himpunan', 'tempat' => 'Ruang Sidang']);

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

        $jadwalAkademik = JadwalAgenda::where('id_akademik', $akademik->id_akademik)->firstOrFail();
        $this->actingAs($admin)
            ->delete(route('agenda.destroy', $jadwalAkademik))
            ->assertRedirect();

        $this->assertDatabaseMissing('agenda_akademik', ['id_akademik' => $akademik->id_akademik]);
        $this->assertDatabaseHas('agenda_non_akademik', ['nama_agenda' => 'Rapat Himpunan']);
    }

    public function test_migration_moves_existing_akademik_agenda_without_losing_its_schedule(): void
    {
        $erdMigration = require database_path('migrations/2026_12_04_000002_update_agenda_tables.php');
        $erdMigration->down();

        $migration = require database_path('migrations/2026_12_04_000001_create_agenda_akademik_table.php');
        $migration->down();

        $oldId = DB::table('agenda_non_akademik')->insertGetId([
            'nama_agenda' => 'KRS Semester Ganjil',
            'kategori' => 'AKADEMIK',
            'jenis' => 'AKADEMIK',
            'status' => 'Wajib',
            'koordinator' => 'Kalender Akademik Kampus',
        ]);
        $scheduleId = DB::table('jadwal_agenda')->insertGetId([
            'id_agenda' => $oldId,
            'tanggal' => '2026-12-14',
            'jam_mulai' => '08:00:00',
        ]);

        $migration->up();

        $newAgendaId = DB::table('agenda_akademik')->where('nama_agenda', 'KRS Semester Ganjil')->value('id_agenda_akademik');
        $this->assertDatabaseHas('jadwal_agenda', [
            'id_jadwal' => $scheduleId,
            'id_agenda' => null,
            'id_agenda_akademik' => $newAgendaId,
        ]);
        $this->assertDatabaseMissing('agenda_non_akademik', ['id_agenda' => $oldId]);

        $migration->down();

        $this->assertDatabaseHas('agenda_non_akademik', [
            'nama_agenda' => 'KRS Semester Ganjil',
            'jenis' => 'AKADEMIK',
        ]);
        $this->assertDatabaseHas('jadwal_agenda', ['id_jadwal' => $scheduleId]);

        $migration->up();
        $erdMigration->up();
        $this->assertSame('KRS Semester Ganjil', JadwalAgenda::findOrFail($scheduleId)->judul);
    }

    public function test_erd_migration_preserves_different_locations_for_shared_agendas(): void
    {
        $migration = require database_path('migrations/2026_12_04_000002_update_agenda_tables.php');
        $migration->down();

        $roomA = Ruangan::create(['nama_ruangan' => 'Ruang A']);
        $roomB = Ruangan::create(['nama_ruangan' => 'Ruang B']);
        $academicId = DB::table('agenda_akademik')->insertGetId(['nama_agenda' => 'Ujian Bersama']);
        $nonAcademicId = DB::table('agenda_non_akademik')->insertGetId(['nama_agenda' => 'Kegiatan Kelas']);

        foreach ([$roomA, $roomB] as $index => $room) {
            DB::table('jadwal_agenda')->insert([
                'id_agenda_akademik' => $academicId,
                'id_ruangan' => $room->id_ruangan,
                'tanggal' => '2026-12-14',
                'jam_mulai' => '08:00:00',
            ]);
            DB::table('jadwal_agenda')->insert([
                'id_agenda' => $nonAcademicId,
                'id_ruangan' => $room->id_ruangan,
                'tanggal' => '2026-12-'.(15 + $index),
                'jam_mulai' => '09:00:00',
            ]);
        }

        $migration->up();

        $this->assertSame(2, AgendaAkademik::where('nama_agenda', 'Ujian Bersama')->count());
        $this->assertSame(2, AgendaNonAkademik::where('nama_agenda', 'Kegiatan Kelas')->count());
        $this->assertSame(['Ruang A', 'Ruang B'], JadwalAgenda::whereNotNull('id_akademik')->orderBy('id_jadwal')->get()->pluck('lokasi')->all());
        $this->assertSame(['Ruang A', 'Ruang B'], JadwalAgenda::whereNotNull('id_non_akademik')->orderBy('id_jadwal')->get()->pluck('lokasi')->all());

        $migration->down();

        $this->assertSame([$roomA->id_ruangan, $roomB->id_ruangan], DB::table('jadwal_agenda')->whereNotNull('id_agenda_akademik')->orderBy('id_jadwal')->pluck('id_ruangan')->all());
        $this->assertSame([$roomA->id_ruangan, $roomB->id_ruangan], DB::table('jadwal_agenda')->whereNotNull('id_agenda')->orderBy('id_jadwal')->pluck('id_ruangan')->all());

        $migration->up();
    }
}
