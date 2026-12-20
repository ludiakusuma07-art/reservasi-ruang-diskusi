<?php
// Tangkap pesan sukses atau error dari proses.php
$status = $_GET['status'] ?? '';
$pesan  = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Ruang Diskusi Kampus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Sistem Reservasi Ruang Diskusi</h1>
        <p>Ajukan peminjaman ruang diskusi kampus.</p>
    </header>

    <main class="container" style="max-width: 550px;">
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
    </main>

    <script src="script.js"></script>
</body>
</html>