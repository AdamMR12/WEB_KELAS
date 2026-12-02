<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Piket;
use Illuminate\Database\Seeder;

class PiketSeeder extends Seeder
{
    public function run(): void
    {
        if (Piket::exists()) {
            return;
        }

        $jadwal = [
            'Senin' => [
                ['nama' => 'Adam Muhammad Rizqy', 'nomor_absen' => 2],
                ['nama' => 'Alya Putri', 'nomor_absen' => 5],
                ['nama' => 'Cendra Kholifah Nuryadin', 'nomor_absen' => 7],
                ['nama' => 'Haikal Rizki Attallah', 'nomor_absen' => 12],
                ['nama' => 'Meidina Fauziah Ulmi', 'nomor_absen' => 13],
            ],
            'Selasa' => [
                ['nama' => 'Aakip Hasan Mutakin', 'nomor_absen' => 1],
                ['nama' => 'Al Ikhsan', 'nomor_absen' => 4],
                ['nama' => 'Aulia Putri Ramadhina', 'nomor_absen' => 6],
                ['nama' => 'Dian Dwi Nazira', 'nomor_absen' => 9],
                ['nama' => 'Farid Nur Fahrudin', 'nomor_absen' => 10],
                ['nama' => 'Nazira Gilda', 'nomor_absen' => 16],
            ],
            'Rabu' => [
                ['nama' => 'Ahmad Septiana Ramdani', 'nomor_absen' => 3],
                ['nama' => 'Dealova Frazelia Setiawan', 'nomor_absen' => 8],
                ['nama' => 'Gendis Wismaya Arimbi', 'nomor_absen' => 11],
                ['nama' => 'Muhammad Nizar Zulhaqy', 'nomor_absen' => 14],
                ['nama' => 'Siti Nuraniyyah', 'nomor_absen' => 22],
            ],
            'Kamis' => [
                ['nama' => 'Putri Nazila Syahrani', 'nomor_absen' => 18],
                ['nama' => 'Regina Ayu Cahyanti', 'nomor_absen' => 20],
                ['nama' => 'Riza Aditia Pirmansyah', 'nomor_absen' => 21],
                ['nama' => 'Zidan Maulana Haitami', 'nomor_absen' => 26],
            ],
            'Jumat' => [
                ['nama' => 'Nadyla Dwi Gayantry', 'nomor_absen' => 15],
                ['nama' => 'Nizar Misbahul Ulum', 'nomor_absen' => 17],
                ['nama' => 'Rafli El Shirazy', 'nomor_absen' => 19],
                ['nama' => 'Sukma Dirja Wijaya', 'nomor_absen' => 23],
                ['nama' => 'Vina Noviyanti', 'nomor_absen' => 24],
                ['nama' => 'Yessy Aiska', 'nomor_absen' => 25],
            ],
        ];
        $tugas = [
            'Mengambil proyektor',
            'Mengambil terminal',
            'Mengambil kabel HDMI',
            'Menghapus papan tulis',
        ];

        $itemByTugas = [
            'Mengambil proyektor' => Item::where('kode_item', 'PRJ-01')->value('id'),
            'Mengambil terminal' => Item::where('kode_item', 'TRM-01')->value('id'),
            'Mengambil kabel HDMI' => Item::where('kode_item', 'KBL-01')->value('id'),
        ];

        foreach ($jadwal as $hari => $anggota) {
            foreach ($anggota as $index => $item) {
                $namaTugas = $tugas[$index % count($tugas)];
                Piket::create([
                    'nama' => $item['nama'],
                    'nomor_absen' => $item['nomor_absen'],
                    'hari' => $hari,
                    'tugas' => $namaTugas,
                    'item_id' => $itemByTugas[$namaTugas] ?? null,
                    'waktu_pengambilan' => '07:00',
                    'waktu_pengembalian' => '15:00',
                ]);
            }
        }
    }
}