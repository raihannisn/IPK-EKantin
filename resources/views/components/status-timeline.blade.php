@props(['steps' => ['Menunggu Konfirmasi', 'Dalam Proses', 'Pesanan Selesai'], 'current' => 0])

{{-- current: 0 = tahap pertama aktif, 1 = tahap kedua aktif, 3 = semua tahap selesai --}}
<ol class="timeline-ipk">
    @foreach ($steps as $n => $label)
        <li class="timeline-ipk__step {{ $n < $current ? 'is-done' : ($n === $current ? 'is-current' : '') }}">
            <span class="timeline-ipk__dot">
                @if ($n < $current)<i class="bi bi-check-lg"></i>@else{{ $n + 1 }}@endif
            </span>
            <span>{{ $label }}</span>
        </li>
    @endforeach
</ol>