<?php

return [
    // Folder cadangan otomatis (dibuat sebelum memulihkan data). Berisi data pribadi: jangan dibagikan.
    'backup_dir' => env('ZAKAT_BACKUP_DIR', storage_path('backup')),
];
