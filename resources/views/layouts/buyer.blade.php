@extends('layouts.app')

@push('styles')
    <link href="{{ asset('assets/css/buyer.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-ipk">
        @yield('buyer')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/buyer.js') }}"></script>
@endpush