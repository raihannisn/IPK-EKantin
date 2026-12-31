// Popup penilaian dipakai bersama untuk semua kartu.
// Saat dibuka, alamat kirim form dan nama kantin diambil dari tombol yang diklik.
const modalNilai = document.getElementById('modalNilai');

if (modalNilai) {
    modalNilai.addEventListener('show.bs.modal', (e) => {
        const tombol = e.relatedTarget;
        if (!tombol) return;

        const form = document.getElementById('formNilai');
        form.reset();
        form.action = tombol.dataset.rateUrl || '#';
        modalNilai.querySelector('[data-rate-name]').textContent = tombol.dataset.rateName || 'kantin ini';
    });
}

// Tombol "Cetak struk"
document.querySelectorAll('[data-print]').forEach((tombol) => {
    tombol.addEventListener('click', () => window.print());
});