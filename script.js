const inputJamMulai = document.getElementById('jam_mulai');
const inputDurasi   = document.getElementById('durasi');
const previewWaktu  = document.getElementById('previewWaktu');

function updatePreview() {
    const mulai  = parseInt(inputJamMulai.value, 10);
    const durasi = parseInt(inputDurasi.value, 10);

    if (isNaN(mulai) || isNaN(durasi)) {
        previewWaktu.textContent = 'Pratinjau jam selesai akan muncul di sini.';
        previewWaktu.style.borderLeftColor = '#2563eb';
        previewWaktu.style.backgroundColor = '#eff6ff';
        previewWaktu.style.color = '#1e40af';
        return;
    }

    const selesai = mulai + durasi;
    const formatMulai   = String(mulai).padStart(2, '0') + ':00';
    const formatSelesai = String(selesai).padStart(2, '0') + ':00';

    if (durasi < 1 || durasi > 4) {
        previewWaktu.textContent = 'Peringatan: Durasi pinjam hanya boleh 1 sampai 4 jam.';
        previewWaktu.style.borderLeftColor = '#dc2626';
        previewWaktu.style.backgroundColor = '#fee2e2';
        previewWaktu.style.color = '#991b1b';
    } else if (mulai < 8 || selesai > 21) {
        previewWaktu.textContent = `Peringatan: Jadwal ${formatMulai} - ${formatSelesai} melewati jam tutup (21:00).`;
        previewWaktu.style.borderLeftColor = '#dc2626';
        previewWaktu.style.backgroundColor = '#fee2e2';
        previewWaktu.style.color = '#991b1b';
    } else {
        previewWaktu.textContent = `Perkiraan jadwal: ${formatMulai} - ${formatSelesai} (${durasi} jam).`;
        previewWaktu.style.borderLeftColor = '#16a34a';
        previewWaktu.style.backgroundColor = '#dcfce7';
        previewWaktu.style.color = '#166534';
    }
}

inputJamMulai.addEventListener('input', updatePreview);
inputDurasi.addEventListener('input', updatePreview);