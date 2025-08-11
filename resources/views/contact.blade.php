{{-- resources/views/kontak.blade.php --}}
@extends('layouts.app')

@section('title', 'Kontak Kami')

@push('styles')
  <!-- CSS Utama HalloNet -->
  <link rel="stylesheet" href="{{ asset('assets/css/hallonet.css') }}">
  <!-- Font Awesome untuk ikon -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-p8fg6RH4R5LQJcC+Yw3nW+7j9KjZbJ+JvQEH+3E3Qsv2V2z8+Twu06r8biNnFV1TUxKDJGr6O9Mk91vZE1gWgw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
@endpush

@section('content')
  <div class="container" style="padding:2rem 1rem;">
    <h1 class="section-title text-center">Kontak Kami</h1>

    {{-- 1) Google Maps Embed --}}
    <div class="map-embed">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.277366862648!2d109.14047327356431!3d-6.857321967085188!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb729dc97cf5f%3A0xf0f16c59b663555b!2sPT%20Indodata%20Solusi%20Persada%20-%20HalloNet%20Tegal!5e0!3m2!1sen!2sid!4v1754414282226!5m2!1sen!2sid"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
    <p class="map-hint">
      Gunakan <kbd>Ctrl</kbd> + <kbd>Scroll</kbd> untuk memperbesar atau memperkecil peta
    </p>

@endsection