<?php

/*
|--------------------------------------------------------------------------
| Daftar modul Website Kelas 2A (Ruang 2A)
|--------------------------------------------------------------------------
| Dipakai oleh sidebar (layouts/panel) dan grid "Modul Kelas" di dashboard.
|
| Cara mengaktifkan modul kelompok lain:
|   1. Daftarkan route-nya di routes/web.php.
|   2. Pastikan nama route sama dengan kunci 'route' di bawah
|      (atau ubah kunci 'route' di sini sesuai nama route kelompok kalian).
|   3. Selesai. Selama route-nya belum ada, menu tampil redup dengan label "Segera".
|
| 'match' = pola nama route untuk menandai menu aktif (dipakai request()->routeIs()).
*/

return [
    'groups' => [
        [
            'title' => 'Akademik',
            'items' => [
                [
                    'label'    => 'Repository Matkul',
                    'desc'     => 'Materi kuliah, video YouTube, PDF, dan pencarian',
                    'kelompok' => 1,
                    'route'    => 'materi.index',
                    'match'    => 'materi.*',
                    'icon'     => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                ],
                [
                    'label'    => 'Jadwal & Agenda',
                    'desc'     => 'Jadwal mata kuliah dan agenda non akademik',
                    'kelompok' => 5,
                    'route'    => 'jadwal-matkul.index',
                    'match'    => 'jadwal-matkul.*',
                    'icon'     => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                ],
            ],
        ],
        [
            'title' => 'Kelas',
            'items' => [
                [
                    'label'    => 'Profil Kelas',
                    'desc'     => 'Identitas prodi, angkatan, dan daftar kelas',
                    'kelompok' => 4,
                    'route'    => 'kelas.index',
                    'match'    => 'kelas.*',
                    'icon'     => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
                ],
                [
                    'label'    => 'Mahasiswa',
                    'desc'     => 'Direktori dan profil anggota kelas',
                    'kelompok' => 4,
                    'route'    => 'mahasiswa.index',
                    'match'    => 'mahasiswa.*',
                    'icon'     => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                ],
                [
                    'label'    => 'Struktur Kelas',
                    'desc'     => 'Susunan pengurus kelas yang aktif',
                    'kelompok' => 4,
                    'route'    => 'struktur-kelas.index',
                    'match'    => 'struktur-kelas.*',
                    'icon'     => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                ],
                [
                    'label'    => 'Jadwal Piket',
                    'desc'     => 'Jadwal piket dan pembagian jobdesk',
                    'kelompok' => 3,
                    'route'    => 'piket.index',
                    'match'    => 'piket.*',
                    'icon'     => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                ],
            ],
        ],
        [
            'title' => 'Kenangan',
            'items' => [
                [
                    'label'    => 'Memory Wall',
                    'desc'     => 'Foto dan video kegiatan kelas',
                    'kelompok' => 2,
                    'route'    => 'memory-wall.index',
                    'match'    => 'memory-wall.*',
                    'icon'     => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                ],
            ],
        ],
        [
            'title' => 'Keuangan',
            'items' => [
                [
                    'label'    => 'Kas Kelas',
                    'desc'     => 'Transaksi kas, riwayat bayar, dan rekap saldo',
                    'kelompok' => 6,
                    'route'    => 'kas.index',
                    'match'    => 'kas.*',
                    'icon'     => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
                ],
            ],
        ],
        [
            'title' => 'Administrasi',
            'items' => [
                [
                    'label'    => 'Laporan',
                    'desc'     => 'Ekspor data kelas dan mahasiswa (PDF/Excel)',
                    'kelompok' => 4,
                    'route'    => 'laporan.index',
                    'match'    => 'laporan.*',
                    'icon'     => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                ],
            ],
        ],
    ],
];
