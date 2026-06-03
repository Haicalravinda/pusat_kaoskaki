@extends('layouts.app')

@section('title', 'Kontak Hubungi Kami | SDM & NGR')

@push('styles')
    @vite(['resources/css/pages/contact.css'])
@endpush

@section('content')
    @include('partials.navbar')
    @include('partials.contact')
    @include('partials.footer')
@endsection

@push('scripts')
    @vite(['resources/js/pages/contact.js'])
@endpush
