<?php
session_start();

// Pastikan hanya menerima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Metode tidak diizinkan. Gunakan POST dari halaman form.');
}

// Fitur Reset Jadwal (untuk demo/pengujian)
if (($_POST['aksi'] ?? '') === 'reset') {
    unset($_SESSION['jadwal']);
    header('Location: index.php?status=sukses&pesan=' . urlencode('Daftar jadwal berhasil direset ke data awal.'));
    exit;
}

// 1. Ambil dan sanitasi data dari $_POST
$nama     = trim(htmlspecialchars($_POST['nama'] ?? ''));
$nim      = trim(htmlspecialchars($_POST['nim'] ?? ''));
$ruangan  = trim(htmlspecialchars($_POST['ruangan'] ?? ''));
$tanggal  = trim(htmlspecialchars($_POST['tanggal'] ?? ''));
$jamMulai = filter_var($_POST['jam_mulai'] ?? '', FILTER_VALIDATE_INT);
$durasi   = filter_var($_POST['durasi'] ?? '', FILTER_VALIDATE_INT);

// 2. Validasi kelengkapan & aturan batas
if ($nama === '' || $nim === '' || $ruangan === '' || $tanggal === '' || $jamMulai === false || $durasi === false) {
    header('Location: index.php?status=error&pesan=' . urlencode('Semua kolom wajib diisi dengan benar.'));
    exit;
}

if ($durasi < 1 || $durasi > 4) {
    header('Location: index.php?status=error&pesan=' . urlencode('Durasi pinjam hanya boleh 1 sampai 4 jam.'));
    exit;
}

$jamSelesai = $jamMulai + $durasi;
if ($jamMulai < 8 || $jamSelesai > 21) {
    header('Location: index.php?status=error&pesan=' . urlencode('Jam selesai tidak boleh melewati jam tutup pukul 21:00.'));
    exit;
}

// Pastikan session jadwal tersedia
if (!isset($_SESSION['jadwal'])) {
    $_SESSION['jadwal'] = [];
}

// 3. Cek jadwal bentrok
foreach ($_SESSION['jadwal'] as $item) {
    if ($item['ruangan'] === $ruangan && $item['tanggal'] === $tanggal) {
        if ($jamMulai < $item['jam_selesai'] && $jamSelesai > $item['jam_mulai']) {
            $pesanBentrok = "Gagal! $ruangan sudah dipesan pada $tanggal pukul " .
                            sprintf('%02d:00', $item['jam_mulai']) . "-" .
                            sprintf('%02d:00', $item['jam_selesai']) . ".";
            header('Location: index.php?status=error&pesan=' . urlencode($pesanBentrok));
            exit;
        }
    }
}

// 4. Simpan ke session jika aman
$_SESSION['jadwal'][] = [
    'nama'        => $nama,
    'nim'         => $nim,
    'ruangan'     => $ruangan,
    'tanggal'     => $tanggal,
    'jam_mulai'   => $jamMulai,
    'jam_selesai' => $jamSelesai
];

header('Location: index.php?status=sukses&pesan=' . urlencode("Reservasi $ruangan berhasil untuk $nama ($nim)! Jadwal: " . sprintf('%02d:00', $jamMulai) . "-" . sprintf('%02d:00', $jamSelesai) . "."));
exit;