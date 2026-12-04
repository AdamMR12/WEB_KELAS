<?php

namespace Tests\Feature;

use App\Models\Jadwal\AgendaAkademik;
use App\Models\Jadwal\AgendaNonAkademik;
use App\Models\Jadwal\JadwalAgenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAcademicAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboards_show_real_upcoming_academic_agendas_without_admissions(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 4)->startOfDay());

        foreach ([
            ['Ujian Akhir Semester', '2026-12-05', null],
            ['Evaluasi Semester', '2026-12-08', null],
            ['Daftar Ulang', '2026-12-10', null],
            ['Awal Semester', '2026-12-12', null],
            ['Libur Kuliah', '2026-12-01', '2026-12-06'],
            ['Penerimaan Mahasiswa Baru', '2026-12-15', null],
            ['Agenda Lewat', '2026-12-01', '2026-12-02'],
        ] as [$title, $start, $end]) {
            $agenda = AgendaAkademik::create(['nama_agenda' => $title]);
            JadwalAgenda::create([
                'id_akademik' => $agenda->id_akademik,
                'tanggal' => $start,
                'tanggal_selesai' => $end,
                'jam_mulai' => '08:00:00',
            ]);
        }

        $nonAcademic = AgendaNonAkademik::create([
            'nama_agenda' => 'Rapat Kelas',
            'kategori' => 'ORGANISASI',
        ]);
        JadwalAgenda::create([
            'id_non_akademik' => $nonAcademic->id_non_akademik,
            'tanggal' => '2026-12-07',
            'jam_mulai' => '08:00:00',
        ]);

        foreach ([User::LEVEL_USER => 'dashboard.user', User::LEVEL_ADMIN => 'dashboard.admin'] as $level => $route) {
            $response = $this->actingAs(User::factory()->create(['level' => $level]))->get(route($route));

            $response->assertOk()
                ->assertSee('Agenda Akademik')
                ->assertSee('5 agenda')
                ->assertSee('Ujian Akhir Semester')
                ->assertSee('Libur Kuliah')
                ->assertSee('Lihat semua agenda (5)')
                ->assertSee('Tampilkan ringkas')
                ->assertSee('Awal Semester')
                ->assertViewHas('academicAgendas', fn ($agendas) => $agendas
                    ->map(fn (JadwalAgenda $schedule) => $schedule->agendaAkademik->nama_agenda)
                    ->all() === [
                        'Libur Kuliah',
                        'Ujian Akhir Semester',
                        'Evaluasi Semester',
                        'Daftar Ulang',
                        'Awal Semester',
                    ]);
        }
    }

    public function test_dashboard_shows_empty_academic_agenda_state(): void
    {
        $response = $this->actingAs(User::factory()->create(['level' => User::LEVEL_USER]))
            ->get(route('dashboard.user'));

        $response->assertOk()
            ->assertSee('Belum ada agenda akademik mendatang.')
            ->assertDontSee('Lihat semua agenda (');
    }
}
