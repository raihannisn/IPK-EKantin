// ----- Tombol "Lihat" / "Sembunyikan" pada input kata sandi -----
document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-toggle-password]');
    if (!tombol) return;

    const input = document.getElementById(tombol.dataset.togglePassword);
    const tampil = input.type === 'password';

    input.type = tampil ? 'text' : 'password';
    tombol.textContent = tampil ? 'Sembunyikan' : 'Lihat';
});

// ----- Toast: ipkToast('Judul', 'Pesan', 'success' | 'danger' | 'warning' | 'info') -----
window.ipkToast = function (judul, pesan = '', tipe = 'success', durasi = 4000) {
    const area = document.getElementById('toast-area');
    if (!area) return;

    const ikon = {
        success: 'bi-check-lg',
        danger:  'bi-x-lg',
        warning: 'bi-exclamation-lg',
        info:    'bi-info-lg',
    };

    const el = document.createElement('div');
    el.className = `toast-ipk toast-ipk--${tipe}`;
    el.setAttribute('role', 'status');
    el.innerHTML = `
        <span class="toast-ipk__icon"><i class="bi ${ikon[tipe] || ikon.info}"></i></span>
        <div class="toast-ipk__text"><strong></strong><p></p></div>
        <button type="button" class="toast-ipk__close" aria-label="Tutup"><i class="bi bi-x"></i></button>`;

    // textContent (bukan innerHTML) supaya aman dari injeksi HTML
    el.querySelector('strong').textContent = judul;
    const p = el.querySelector('p');
    if (pesan) { p.textContent = pesan; } else { p.remove(); }

    const tutup = () => {
        el.classList.remove('is-show');
        setTimeout(() => el.remove(), 300);
    };
    el.querySelector('.toast-ipk__close').addEventListener('click', tutup);

    area.appendChild(el);
    requestAnimationFrame(() => el.classList.add('is-show'));
    setTimeout(tutup, durasi);
};

// ----- Form dengan atribut data-loading: tombol submit berubah jadi loading -----
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.hasAttribute('data-loading')) return;

    const tombol = form.querySelector('[type="submit"]');
    if (tombol) {
        tombol.classList.add('is-loading');
        tombol.disabled = true;
    }
});

// Kalau pengguna menekan tombol Back, kembalikan tombol ke keadaan normal
window.addEventListener('pageshow', () => {
    document.querySelectorAll('.btn-ipk.is-loading').forEach((b) => {
        b.classList.remove('is-loading');
        b.disabled = false;
    });
});

// Layar loading: tampil sejak halaman mulai dimuat, hilang setelah semua aset selesai dimuat.
(function () {
    const loader = document.getElementById('pageLoader');
    if (!loader) return;

    const sembunyikan = () => loader.classList.add('is-hidden');

    if (document.readyState === 'complete') sembunyikan();
    window.addEventListener('load', sembunyikan);
    window.addEventListener('pageshow', sembunyikan);   // saat tombol Back
    setTimeout(sembunyikan, 8000);                      // pengaman: jangan menutup halaman lebih dari 8 detik

    // Untuk dipakai nanti (mis. saat memuat data): ipkLoading(true) menampilkan, ipkLoading(false) menyembunyikan.
    window.ipkLoading = (tampil = true) => loader.classList.toggle('is-hidden', !tampil);
})();