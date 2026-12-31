@props([
    'headers' => [],                      // ['No. Pesanan', 'Pelanggan', ['label' => 'Total', 'class' => 'is-end']]
    'empty'   => 'Belum ada data.',       // teks saat tidak ada baris
    'icon'    => 'bi-inbox',              // ikon untuk tampilan kosong
])

<div {{ $attributes->class(['table-ipk']) }}>
    <div class="table-ipk__scroll">
        <table class="table-ipk__table">
            <thead>
                <tr>
                    @foreach ($headers as $h)
                        @php
                            $teks  = is_array($h) ? ($h['label'] ?? '') : $h;
                            $kelas = is_array($h) ? ($h['class'] ?? '') : '';
                        @endphp
                        <th scope="col" class="{{ $kelas }}">{{ $teks }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if (trim((string) $slot) === '')
                    <tr>
                        <td colspan="{{ max(count($headers), 1) }}" class="table-ipk__empty">
                            <i class="bi {{ $icon }}"></i>
                            {{ $empty }}
                        </td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>

    @isset($footer)
        <div class="table-ipk__foot">{{ $footer }}</div>
    @endisset
</div>