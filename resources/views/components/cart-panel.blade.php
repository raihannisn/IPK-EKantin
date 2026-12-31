@props(['items' => [], 'checkoutUrl' => '#', 'bare' => false])

@php
    $subtotal = collect($items)->sum(fn ($i) => $i['harga'] * $i['qty']);
@endphp

<section class="{{ $bare ? 'cart-panel--bare' : 'card-ipk cart-panel' }}" data-cart>
    @unless ($bare)
        <h2 class="card-ipk__title mb-3"><i class="bi bi-cart2"></i> Pesanan Kamu</h2>
    @endunless

    @forelse ($items as $item)
        <div class="cart-item" data-cart-item data-price="{{ $item['harga'] }}">
            <div class="thumb-ipk">
                @if (! empty($item['gambar']))
                    <img src="{{ asset($item['gambar']) }}" alt="{{ $item['nama'] }}" loading="lazy">
                @endif
            </div>

            <div class="cart-item__body">
                <strong>{{ $item['nama'] }}</strong>
                <small>{{ $item['kantin'] ?? '' }}</small>
            </div>

            <div class="cart-item__side">
                <div class="cart-item__ctrl">
                    <x-qty-stepper :value="$item['qty']" />
                    <form method="POST" action="{{ url('/keranjang/' . ($item['id'] ?? $loop->iteration)) }}" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove" aria-label="Hapus {{ $item['nama'] }}"
                                data-confirm="Hapus {{ $item['nama'] }} dari keranjang?"
                                data-confirm-title="Hapus item"
                                data-confirm-ok="Ya, hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
                <span class="cart-item__price" data-line-total>
                    Rp{{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                </span>
            </div>
        </div>
    @empty
        <x-empty-state icon="bi-cart" title="Keranjang kosong" text="Tambahkan menu favoritmu." class="py-3" />
    @endforelse

    <div class="cart-panel__sum">
        <span>Subtotal:</span>
        <span data-subtotal>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
    </div>

    <x-button variant="gradient" :href="$checkoutUrl" block>Checkout Pesanan</x-button>
</section>