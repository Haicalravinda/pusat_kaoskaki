@extends('layouts.app')

@section('title', 'Produk | SDM & NGR Pusat Kaos Kaki')

@push('styles')
    @vite(['resources/css/pages/products.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.products')
    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/products.js'])
@endpush
