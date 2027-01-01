const fmtRupiah = (n) => 'Rp' + Number(n).toLocaleString('id-ID');

// 1) Checkout: saat jumlah berubah, perbarui TOTAL (subtotal + biaya layanan).
//    Subtotal dihitung oleh buyer.js, di sini kita hanya menambah biayanya.
document.addEventListener('qty:change', () => {
    const sub   = document.querySelector('[data-subtotal]');
    const total = document.querySelector('[data-total]');
    if (!sub || !total) return;

    const angka  = Number(sub.textContent.replace(/\D/g, ''));
    const biaya  = Number(total.dataset.fee || 0);
    const diskon = Number(total.dataset.discountAmount || 0);
    total.textContent = fmtRupiah(Math.max(0, angka - diskon) + biaya);
});

// 2) QRIS: hitung mundur dari waktu kedaluwarsa yang dikirim BE.
//    Hanya tampilan. Status bayar tetap ditentukan BE.
document.querySelectorAll('[data-countdown]').forEach((el) => {
    const batas = new Date(el.dataset.countdown).getTime();
    const angka = el.querySelector('[data-countdown-text]');

    const tick = () => {
        const sisa = Math.max(0, Math.floor((batas - Date.now()) / 1000));

        if (sisa === 0) {
            el.classList.add('is-expired');
            angka.textContent = 'Waktu pembayaran habis';
            clearInterval(timer);
            el.dispatchEvent(new CustomEvent('countdown:end', { bubbles: true }));
            return;
        }

        const mm = String(Math.floor(sisa / 60)).padStart(2, '0');
        const ss = String(sisa % 60).padStart(2, '0');
        angka.textContent = `${mm}:${ss}`;
    };

    const timer = setInterval(tick, 1000);
    tick();
});