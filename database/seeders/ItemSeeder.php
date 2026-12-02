<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Kabel;
use App\Models\KartuLab;
use App\Models\Proyektor;
use App\Models\Terminal;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $proyektor = Item::updateOrCreate(
            ['kode_item' => 'PRJ-01'],
            ['nama_item' => 'Proyektor Kelas', 'jenis_item' => 'proyektor', 'status_item' => 'tersedia']
        );
        Proyektor::updateOrCreate(
            ['item_id' => $proyektor->id],
            ['merek' => 'Epson', 'no_seri' => 'EPS-2024-0017']
        );

        $terminal = Item::updateOrCreate(
            ['kode_item' => 'TRM-01'],
            ['nama_item' => 'Terminal Listrik', 'jenis_item' => 'terminal', 'status_item' => 'tersedia']
        );
        Terminal::updateOrCreate(
            ['item_id' => $terminal->id],
            ['jumlah_soket' => 6]
        );

        $kabel = Item::updateOrCreate(
            ['kode_item' => 'KBL-01'],
            ['nama_item' => 'Kabel HDMI', 'jenis_item' => 'kabel', 'status_item' => 'tersedia']
        );
        Kabel::updateOrCreate(
            ['item_id' => $kabel->id],
            ['jenis_kabel' => 'HDMI']
        );

        $kartuLab = Item::updateOrCreate(
            ['kode_item' => 'KRT-01'],
            ['nama_item' => 'Kartu Akses Lab Komputer', 'jenis_item' => 'kartu_lab', 'status_item' => 'tersedia']
        );
        KartuLab::updateOrCreate(
            ['item_id' => $kartuLab->id],
            ['no_kartu' => 'LAB-0231', 'laboratorium' => 'Lab Komputer 1', 'masa_berlaku' => '2027-02-28']
        );
    }
}
