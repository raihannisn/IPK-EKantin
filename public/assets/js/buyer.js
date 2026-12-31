const rupiah = (angka) => 'Rp' + Number(angka).toLocaleString('id-ID');


function hitungKeranjang(panel) {
    let subtotal = 0;

    panel.querySelectorAll('[data-cart-item]').forEach((item) => {
        const harga = Number(item.dataset.price);
        const qty   = Number(item.querySelector('[data-qty-value]').textContent);
        const total = harga * qty;

        const keluaran = item.querySelector('[data-line-total]');
        if (keluaran) keluaran.textContent = rupiah(total);

        subtotal += total;
    });

    const out = panel.querySelector('[data-subtotal]');
    if (out) out.textContent = rupiah(subtotal);
}


document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-qty-minus], [data-qty-plus]');
    if (!tombol) return;

    const kotak  = tombol.closest('.qty-ipk');
    const angka  = kotak.querySelector('[data-qty-value]');
    const tambah = tombol.hasAttribute('data-qty-plus');
    const baru   = Math.max(1, Number(angka.textContent) + (tambah ? 1 : -1));

    angka.textContent = baru;

    const panel = tombol.closest('[data-cart]');
    if (panel) hitungKeranjang(panel);

   
    kotak.dispatchEvent(new CustomEvent('qty:change', { bubbles: true, detail: { value: baru } }));
});


document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-add-to-cart]');
    if (!tombol || tombol.disabled) return;

    const badge = document.querySelector('[data-cart-badge]');
    if (badge) badge.textContent = Number(badge.textContent) + 1;

    window.ipkToast?.('Ditambahkan', 'Menu masuk ke keranjang.', 'success', 2000);
});