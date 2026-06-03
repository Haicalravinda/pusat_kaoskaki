@extends('layouts.app')

@section('title', 'Tentang Kami | SDM & NGR Pusat Kaos Kaki')

@push('styles')
    @vite(['resources/css/pages/about.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.about')
    @include('partials.contact')
    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/about.js'])
@endpush
