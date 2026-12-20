const inputJamMulai = document.getElementById('jam_mulai');
const inputDurasi   = document.getElementById('durasi');
const previewBox    = document.getElementById('previewWaktu');

function updatePreview() {
    const mulai  = parseInt(inputJamMulai.value, 10);
    const durasi = parseInt(inputDurasi.value, 10);

    if (isNaN(mulai) || isNaN(durasi)) {
        previewBox.textContent = 'Pratinjau jam selesai akan muncul di sini.';
        return;
    }

    const selesai = mulai + durasi;
    const formatMulai = String(mulai).padStart(2, '0') + ':00';
    const formatSelesai = String(selesai).padStart(2, '0') + ':00';

    if (selesai > 21) {
        previewBox.textContent = `Peringatan: Jadwal ${formatMulai} - ${formatSelesai} melewati jam tutup (21:00).`;
        previewBox.style.borderLeftColor = '#dc2626';
    } else {
        previewBox.textContent = `Perkiraan jadwal: ${formatMulai} - ${formatSelesai} (${durasi} jam).`;
        previewBox.style.borderLeftColor = '#2563eb';
    }
}

inputJamMulai.addEventListener('input', updatePreview);
inputDurasi.addEventListener('input', updatePreview);