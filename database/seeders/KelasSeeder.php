<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $dataKelas = [
            [
                'ID_Kelas'      => 'K001',
                'Nama_Kelas'    => 'Sistem Informasi 2A',
                'Program_Studi' => 'D-III Sistem Informasi',
                'Jurusan'       => 'Jurusan Teknologi Informasi dan Komputer',
                'Institusi'     => 'Politeknik Negeri Subang',
                'Dosen_Wali'    => 'Rahmat Irsyada, M.Pd. & Usep Abdul Rosid, M.Kom.',
                'Mata_Kuliah'   => 'Pemrograman Website [PSI3310]',
                'Deskripsi'     => 'Kelas Sistem Informasi 2A (SI2A) merupakan wadah pembelajaran kolaboratif Program Studi D-III Sistem Informasi, Jurusan Teknologi Informasi dan Komputer di Politeknik Negeri Subang.',
                'Angkatan'      => 2025,
            ],
        ];

        foreach ($dataKelas as $kelas) {
            Kelas::updateOrCreate(
                ['ID_Kelas' => $kelas['ID_Kelas']],
                $kelas
            );
        }
    }
}
