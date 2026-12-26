@extends('layouts.app')

@section('title', 'YaJasa (yajasa.id) — Platform Penghubung Jasa Terpercaya')
@section('meta_description', 'Cari jasa apa saja lebih cepat dan terkoordinasi bersama YaJasa. Menghubungkan pelanggan dengan mitra jasa terkurasi di Jabodetabek.')

@push('head')
    <x-seo.json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('yajasa.brand.name'),
        'url' => url('/'),
        'logo' => asset('images/logo-yajasa.png'),
        'telephone' => '+62-812-9205-9125',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalan Waru No. 69, Cilangkap, Cipayung',
            'addressLocality' => 'Jakarta Timur',
            'addressRegion' => 'DKI Jakarta',
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+62-812-9205-9125',
            'contactType' => 'customer service',
            'areaServed' => 'ID',
            'availableLanguage' => 'Indonesian',
        ],
    ]" />
@endpush

@section('content')
    @include('public.home._hero')
    @include('public.home._categories')
    @include('public.home._how-it-works')
    @include('public.home._why-yajasa')
    @include('public.home._coverage-and-vendors')
    @include('public.home._partner-banner')
    @include('public.home._contact-strip')
@endsection
