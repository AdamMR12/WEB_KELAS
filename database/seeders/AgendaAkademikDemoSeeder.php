<?php

namespace Database\Seeders;

use App\Models\Jadwal\AgendaAkademik;
use App\Models\Jadwal\JadwalAgenda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgendaAkademikDemoSeeder extends Seeder
{
    public function run(): void
    {
        $examples = [
            ['Contoh: Evaluasi Semester Gasal', '2027-01-04', '2027-01-08'],
            ['Contoh: Pengisian KRS Semester Genap', '2027-01-11', '2027-01-15'],
            ['Contoh: Daftar Ulang Semester Genap', '2027-01-18', '2027-01-29'],
            ['Contoh: Awal Perkuliahan Semester Genap', '2027-02-01', null],
        ];

        DB::transaction(function () use ($examples): void {
            foreach ($examples as [$title, $start, $end]) {
                $agenda = AgendaAkademik::firstOrCreate(
                    ['nama_agenda' => $title, 'sumber' => 'Data contoh presentasi'],
                    ['deskripsi' => 'Data contoh untuk pratinjau. Tanggal ini bukan kalender akademik resmi.', 'status' => 'Mendatang']
                );

                JadwalAgenda::firstOrCreate(
                    ['id_akademik' => $agenda->id_akademik],
                    ['tanggal' => $start, 'tanggal_selesai' => $end, 'jam_mulai' => '08:00:00', 'waktu_label' => '-']
                );
            }
        });
    }
}
