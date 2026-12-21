<?php

return [
    // Zakat yang disalurkan lewat sistem ini. Tampil di halaman masuk, beranda, dan laporan.
    'cakupan' => 'Penyaluran zakat fitrah dan zakat maal untuk mustahik golongan fakir dan miskin',

    // Folder cadangan otomatis (dibuat sebelum memulihkan data). Berisi data pribadi: jangan dibagikan.
    'backup_dir' => env('ZAKAT_BACKUP_DIR', storage_path('backup')),

    // Kalkulator bantu skor tempat tinggal (0-100) di formulir mustahik.
    // Bobot dan nilai pilihan ditetapkan bersama pengurus; jumlah bobot harus 100.
    // Skor akhir = jumlah (nilai pilihan x bobot / 100), dibulatkan ke bilangan bulat.
    'skor_rumah' => [
        'bangunan' => [
            'label' => 'Kondisi bangunan',
            'bantuan' => 'Dinding, lantai, dan atap',
            'bobot' => 50,
            'pilihan' => ['Buruk' => 0, 'Cukup' => 50, 'Baik' => 100],
        ],
        'kepemilikan' => [
            'label' => 'Status kepemilikan',
            'bantuan' => 'Rumah yang ditempati',
            'bobot' => 25,
            'pilihan' => ['Menumpang' => 0, 'Mengontrak' => 50, 'Milik sendiri' => 100],
        ],
        'kelayakan' => [
            'label' => 'Kelayakan',
            'bantuan' => 'Air bersih, listrik, sanitasi, dan ventilasi',
            'bobot' => 25,
            'pilihan' => ['Buruk' => 0, 'Cukup' => 50, 'Baik' => 100],
        ],
    ],
];
