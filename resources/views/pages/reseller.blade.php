@extends('layouts.app')

@section('title', 'Reseller | SDM & NGR Pusat Kaos Kaki')

@push('styles')
    @vite(['resources/css/pages/reseller.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.reseller')
    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/reseller.js'])
@endpush
