<?php
session_start();

// Inisialisasi jadwal contoh jika sesi masih kosong
if (!isset($_SESSION['jadwal'])) {
    $_SESSION['jadwal'] = [
        [
            'nama'        => 'Ludia Kusuma Wijayanti',
            'nim'         => 'A12.2025.07328',
            'ruangan'     => 'Ruang Diskusi A',
            'tanggal'     => '2026-12-21',
            'jam_mulai'   => 10,
            'jam_selesai' => 12
        ],
        [
            'nama'        => 'Vania Fitra Dwi Ramadhani',
            'nim'         => 'A12.2025.07325',
            'ruangan'     => 'Lab Mini',
            'tanggal'     => '2026-12-21',
            'jam_mulai'   => 13,
            'jam_selesai' => 15
        ]
    ];
}

// Tangkap pesan sukses atau error dari proses.php
$status     = $_GET['status'] ?? '';
$pesan      = $_GET['pesan'] ?? '';
$jadwalList = $_SESSION['jadwal'];
?>
<!DOCTYPE html>
<html="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Ruang Diskusi Kampus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Sistem Reservasi Ruang Diskusi</h1>
        <p>Ajukan peminjaman ruang diskusi kampus secara cepat dan cek jadwal kosong otomatis.</p>
    </header>

    <main class="container">
        <!-- Kolom Kiri: Form Peminjaman -->
        <section class="card">
            <h2>Form Peminjaman</h2>

            <?php if ($pesan): ?>
                <div class="alert <?= $status === 'sukses' ? 'alert-sukses' : 'alert-error' ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form action="proses.php" method="post" id="formReservasi">
                <label for="nama">Nama Peminjam</label>
                <input type="text" id="nama" name="nama" required placeholder="Contoh: Ludia Kusuma Wijayanti">

                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" required placeholder="Contoh: A12.2025.07328">

                <label for="ruangan">Pilih Ruangan</label>
                <select id="ruangan" name="ruangan" required>
                    <option value="">-- Pilih Ruangan --</option>
                    <option value="Ruang Diskusi A">Ruang Diskusi A</option>
                    <option value="Ruang Diskusi B">Ruang Diskusi B</option>
                    <option value="Lab Mini">Lab Mini</option>
                </select>

                <label for="tanggal">Tanggal Pinjam</label>
                <input type="date" id="tanggal" name="tanggal" value="2026-12-21" required>

                <label for="jam_mulai">Jam Mulai (08:00 - 20:00)</label>
                <input type="number" id="jam_mulai" name="jam_mulai" min="8" max="20" required placeholder="Contoh: 11">

                <label for="durasi">Durasi (1 - 4 Jam)</label>
                <input type="number" id="durasi" name="durasi" min="1" max="4" required placeholder="Contoh: 2">

                <!-- Tempat pratinjau JavaScript -->
                <div class="preview" id="previewWaktu">
                    Pratinjau jam selesai akan muncul di sini.
                </div>

                <button type="submit">Ajukan Reservasi</button>
            </form>
        </section>

        <!-- Kolom Kanan: Daftar Jadwal Terkonfirmasi -->
        <section class="card">
            <div class="header-jadwal">
                <h2>Daftar Jadwal Terkonfirmasi</h2>
                <form action="proses.php" method="post" onsubmit="return confirm('Reset semua jadwal ke kondisi awal?');">
                    <input type="hidden" name="aksi" value="reset">
                    <button type="submit" class="btn-reset">Reset Jadwal</button>
                </form>
            </div>

            <?php if (empty($jadwalList)): ?>
                <p class="kosong">Belum ada jadwal yang terkonfirmasi.</p>
            <?php else: ?>
                <div class="list-jadwal">
                    <?php foreach ($jadwalList as $item): ?>
                        <div class="item-jadwal">
                            <div class="item-top">
                                <strong><?= htmlspecialchars($item['ruangan']) ?></strong>
                                <span class="badge">Terkonfirmasi</span>
                            </div>
                            <p class="item-info">
                                <?= htmlspecialchars($item['tanggal']) ?> | 
                                <?= sprintf('%02d:00', $item['jam_mulai']) ?> - <?= sprintf('%02d:00', $item['jam_selesai']) ?>
                            </p>
                            <p class="item-peminjam">
                                Peminjam: <?= htmlspecialchars($item['nama']) ?> (<?= htmlspecialchars($item['nim']) ?>)
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>