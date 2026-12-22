# Sistem Penyaluran Zakat

Sistem pendukung keputusan untuk menentukan prioritas penerima zakat fitrah dan zakat maal di Masjid Al Muhajirin Cibubur. Prioritas dihitung dengan metode **Fuzzy Mamdani**, sedangkan keputusan akhir tetap ada pada pengurus.

## Fitur

- **Pendaftaran mustahik** lewat formulir publik (`/daftar`) dengan unggahan KTP, KK, dan SKTM (opsional). Calon penerima tidak perlu akun.
- **Cek status** pendaftaran dengan nama dan tanggal lahir (`/cek`).
- **Verifikasi** oleh Sekretaris: memeriksa berkas, lalu menilai kondisi rumah dan kesehatan dengan skala 1 sampai 5.
- **Periode penyaluran** untuk zakat fitrah atau maal, berbentuk beras (kg) atau uang (Rp).
- **Perhitungan prioritas** dengan 4 kriteria (penghasilan, tanggungan, kondisi tempat tinggal, kesehatan) dan 81 aturan. Aturan dan himpunan fuzzy bisa diubah.
- **Penetapan penerima** (bisa banyak sekaligus), pencatatan penyaluran, dan penguncian periode.
- **Laporan**: daftar penerima, laporan penyaluran, peringkat, kesesuaian dengan penilaian pengurus, dan ekspor CSV.

## Peran

| Peran | Tugas |
|---|---|
| Mustahik (tanpa akun) | Mendaftar dan mengecek status |
| Sekretaris (admin) | Verifikasi mustahik, aturan dan himpunan fuzzy, pengguna, melihat periode dan laporan |
| Bendahara | Membuat dan mengelola periode: isi zakat, hitung prioritas, tetapkan penerima, salurkan, kunci periode, laporan |

## Teknologi

Laravel 13, PHP 8.4, SQLite, Docker.

## Menjalankan

Syarat: Docker Desktop.

```bash
cd docker
docker compose up -d --build
```

Aplikasi terbuka di http://127.0.0.1:8000 dan hanya bisa diakses dari komputer yang sama. Saat pertama dibuka, aplikasi meminta membuat akun Sekretaris. Akun Bendahara ditambahkan di menu **Pengguna**. Di Windows bisa juga dengan `docker/Mulai-Docker.bat` dan `docker/Berhenti-Docker.bat`.

Data disimpan di volume Docker `spk-zakat_zakat-data`. Jangan menjalankan `docker compose down -v`, karena itu menghapus semua data.

`database/spk_zakat.sql` berisi contoh data (25 mustahik dan 3 periode) tanpa akun, untuk dipelajari atau diimpor ke SQLite.

### Cadangan data

```bash
cd docker
docker compose cp web:/data/database.sqlite cadangan.sqlite
```

Berkas cadangan berisi data pribadi mustahik, jadi jangan dibagikan. Untuk memulihkan, salin kembali dengan `docker compose cp cadangan.sqlite web:/data/database.sqlite` lalu `docker compose restart web`.

### Lupa kata sandi

```bash
cd docker
docker compose exec web php artisan zakat:reset-password
```

## Pengembangan

Tes memakai PHPUnit dan SQLite di memori:

```bash
composer install
php artisan test
```

## Catatan

Dibuat sebagai bagian dari skripsi. Hasil perhitungan hanya saran bagi pengurus.
