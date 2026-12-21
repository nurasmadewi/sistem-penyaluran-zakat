<?php

return [
    // Zakat yang disalurkan lewat sistem ini. Tampil di halaman masuk, beranda, dan laporan.
    'cakupan' => 'Penyaluran zakat fitrah dan zakat maal untuk mustahik golongan fakir dan miskin',

    // Folder cadangan otomatis (dibuat sebelum memulihkan data). Berisi data pribadi: jangan dibagikan.
    'backup_dir' => env('ZAKAT_BACKUP_DIR', storage_path('backup')),
];
