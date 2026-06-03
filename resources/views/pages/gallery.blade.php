@extends('layouts.app')

@section('title', 'Galeri | SDM & NGR Pusat Kaos Kaki')

@push('styles')
    @vite(['resources/css/pages/gallery.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.gallery')
    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/gallery.js'])
@endpush
