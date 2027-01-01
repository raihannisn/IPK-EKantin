const rupiah = (angka) => 'Rp' + Number(angka).toLocaleString('id-ID');
const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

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

// Stepper (- / +) pada detail produk dan panel keranjang
document.addEventListener('click', async (e) => {
    const tombol = e.target.closest('[data-qty-minus], [data-qty-plus]');
    if (!tombol) return;

    const kotak  = tombol.closest('.qty-ipk');
    const angka  = kotak.querySelector('[data-qty-value]');
    const lama   = Number(angka.textContent);
    const tambah = tombol.hasAttribute('data-qty-plus');
    const baru   = Math.max(1, lama + (tambah ? 1 : -1));

    if (baru === lama) return;

    angka.textContent = baru;

    const panel = tombol.closest('[data-cart]');
    if (panel) hitungKeranjang(panel);

    kotak.dispatchEvent(new CustomEvent('qty:change', { bubbles: true, detail: { value: baru } }));

    // Jika berada di item keranjang yang terhubung ke BE, sinkronkan ke database
    const cartItem = tombol.closest('[data-cart-item]');
    const updateUrl = cartItem?.dataset.updateUrl;
    if (!updateUrl) return;

    try {
        const res = await fetch(updateUrl, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({ quantity: baru }),
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            angka.textContent = lama;
            if (panel) hitungKeranjang(panel);
            kotak.dispatchEvent(new CustomEvent('qty:change', { bubbles: true, detail: { value: lama } }));
            window.ipkToast?.('Gagal memperbarui', data.message || 'Stok tidak mencukupi.', 'danger', 2500);
            return;
        }

        if (data.summary) {
            const subEl = document.querySelector('[data-subtotal]');
            const discRow = document.querySelector('[data-discount-row]');
            const discEl = document.querySelector('[data-discount]');
            const totalEl = document.querySelector('[data-total]');

            if (subEl) subEl.textContent = rupiah(data.summary.subtotal);
            if (discEl) {
                discEl.textContent = '-' + rupiah(data.summary.discount_amount);
                discEl.dataset.discountValue = data.summary.discount_amount;
            }
            if (discRow) {
                discRow.classList.toggle('d-none', Number(data.summary.discount_amount) <= 0);
            }
            if (totalEl) {
                const fee = Number(totalEl.dataset.fee || 0);
                totalEl.dataset.discountAmount = data.summary.discount_amount;
                totalEl.textContent = rupiah(Number(data.summary.total_amount) + fee);
            }
        }
    } catch {
        angka.textContent = lama;
        if (panel) hitungKeranjang(panel);
        kotak.dispatchEvent(new CustomEvent('qty:change', { bubbles: true, detail: { value: lama } }));
        window.ipkToast?.('Koneksi bermasalah', 'Gagal menghubungi server.', 'danger', 2500);
    }
});

// Tambah produk cepat dari product-card ke POST /cart/items
document.addEventListener('click', async (e) => {
    const tombol = e.target.closest('[data-add-to-cart]');
    if (!tombol || tombol.disabled) return;

    const productId = Number(tombol.dataset.addToCart);
    if (!productId) return;

    const container = tombol.closest('[data-cart-add-url]');
    const addUrl = container?.dataset.cartAddUrl || '/cart/items';
    const loginUrl = container?.dataset.loginUrl || '/login';

    tombol.disabled = true;

    try {
        const res = await fetch(addUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 }),
        });

        if (res.status === 401) {
            window.location.href = loginUrl;
            return;
        }

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
            window.ipkToast?.('Tidak dapat menambahkan', data.message || 'Gagal menambahkan ke keranjang.', 'danger', 2500);
            return;
        }

        window.ipkToast?.('Ditambahkan', data.message || 'Menu masuk ke keranjang.', 'success', 1500);

        // Jika ada panel keranjang di halaman (misal Beranda), muat ulang agar daftar item sinkron dengan DB
        if (document.querySelector('[data-cart]')) {
            setTimeout(() => window.location.reload(), 450);
        }
    } catch {
        window.ipkToast?.('Koneksi bermasalah', 'Gagal menghubungi server.', 'danger', 2500);
    } finally {
        tombol.disabled = false;
    }
});