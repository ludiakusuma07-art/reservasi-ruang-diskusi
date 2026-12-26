# Sistem Reservasi Ruang Diskusi Kampus

Proyek Akhir Pemrograman Web Dasar (PWD) — Aplikasi web sederhana untuk pengajuan peminjaman ruang diskusi kampus dengan validasi aturan jam operasional dan deteksi jadwal bentrok otomatis.

## Anggota Kelompok
- **Ludia Kusuma Wijayanti** (A12.2025.07328)
- **Vania Fitra Dwi Ramadhani** (A12.2025.07325)

## Fitur Utama
- **Form Peminjaman Responsif:** Input nama, NIM, ruangan, tanggal, jam mulai, dan durasi (nyaman dibuka di layar desktop maupun HP).
- **Pratinjau Jam Selesai (JavaScript):** Menghitung dan menampilkan perkiraan jam selesai secara langsung tanpa memuat ulang halaman (*live preview*), serta memberi peringatan merah jika melewati jam tutup pukul 21:00.
- **Validasi & Cek Bentrok Server-Side (PHP):** Memproses data via metode `POST`, sanitasi input dengan `htmlspecialchars()` dan `FILTER_VALIDATE_INT`, pembatasan durasi 1–4 jam (maksimal selesai pukul 21:00), serta pengecekan irisan jadwal.
- **Daftar Jadwal Terkonfirmasi & Reset Jadwal:** Menampilkan daftar reservasi yang sudah masuk menggunakan penyimpanan sementara PHP (`$_SESSION`) tanpa database, dilengkapi tombol **Reset Jadwal** untuk pengujian.

## Teknologi yang Digunakan
- HTML
- CSS (Grid & Flexbox responsif)
- JavaScript
- PHP (`POST` & `$_SESSION`)

## Cara Menjalankan di Lokal (XAMPP)
1. Pindahkan folder proyek ke dalam direktori `htdocs` XAMPP.
2. Nyalakan modul **Apache** di XAMPP Control Panel (tidak perlu menyalakan MySQL).
3. Buka browser dan akses: `http://localhost/reservasi-ruang-diskusi/index.php`

## Skenario Pengujian
| Skenario | Input | Hasil yang Diharapkan |
| --- | --- | --- |
| Normal | Ruang Diskusi B, 2026-12-21, jam 10, durasi 2 jam | Diterima, selesai pukul 12:00 dan muncul di daftar jadwal |
| Batas | Jam 20, durasi 2 jam | Ditolak, melewati jam tutup pukul 21:00 |
| Tidak Valid (Bentrok) | Ruang Diskusi A, 2026-12-21, jam 11, durasi 1 jam | Ditolak, tabrakan dengan jadwal 10:00–12:00 |
| Layar Kecil (360px) | Buka di tampilan HP / DevTools mobile | Rapi, terbaca jelas tanpa *horizontal scroll* |