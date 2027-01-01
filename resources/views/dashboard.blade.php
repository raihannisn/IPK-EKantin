@if (($roleLabel ?? null) === 'Kasir')
    @include('cashier.dashboard')
@elseif (($roleLabel ?? null) === 'Dapur')
    @include('kitchen.antrean')
@elseif (($roleLabel ?? null) === 'Pembeli')
    @include('buyer.dashboard')
@else
    <x-app-layout>
        <div class="container py-5">
            <div class="card-ipk">
                <h1 class="page-title mb-2">Dashboard</h1>
                <p class="mb-0">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>!
                    Anda login sebagai <strong>{{ $roleLabel ?? auth()->user()->role?->name }}</strong>.
                </p>
            </div>
        </div>
    </x-app-layout>
@endif