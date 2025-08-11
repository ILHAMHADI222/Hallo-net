@extends('layouts.app')

@section('title', 'Tentang Kami')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hallonet.css') }}">
@endpush

@section('content')
  {{-- existing content… --}}
   
  <!-- Deskripsi Tentang Kami -->
  <div class="about-container">
    <h1 class="about-title">Tentang Kami</h1>
    <p class="about-content">HALLO.NET adalah perusahaan penyedia jasa di sektor managed service provider. Perusahaan kami memiliki fokus dalam menangani kebutuhan internet, infrastruktur, data center, dan aplikasi yang terintegrasi. Dengan tagline “Infinite Journey” menunjukkan tujuan HALLO.NET sebagai mitra terpercaya yang akan membawa perusahaan Anda dalam perjalanan tanpa batas menuju kemajuan teknologi yang tidak terbatas.</p>
    <p class="about-content">Saat ini, kami dengan cepat memperluas infrastruktur jaringan dan layanan di seluruh Indonesia. Klien kami menjangkau banyak industri dan pekerjaan yang berbeda, termasuk start-up baru, usaha kecil dan menengah (UKM) dan rumah kantor. Solusi end-to-end berbasis Internet kami memungkinkan UKM untuk melakukan diversifikasi dan beralih dari bisnis yang khas menuju pembangunan dan menjelajah media baru untuk menjangkau pelanggan, sehingga mendapat untung dari kehadiran online mereka.</p>
  </div>

  {{-- Section “Tim yang Berpengalaman” --}}
  <section class="about-experience">
    <div class="container exp-content">
      <div class="exp-left">
        <img src="https://hallonet.id/wp-content/uploads/2023/05/about-1-1.jpg"
             alt="Team at work" class="exp-image" />
        <div class="exp-card customers">
          <span class="exp-number1">67+</span>
          <span class="exp-label">Customers</span>
        </div>
        <div class="exp-card projects">
          <span class="exp-number2">35+</span>
          <span class="exp-label">Total Projects</span>
        </div>
      </div>
      <div class="exp-right">
        <h2 class="exp-title">Tim yang Berpengalaman</h2>
        <div class="exp-bar">
          <span>Internet Service</span>
          <div class="bar-bg"><div class="bar-fill" style="width:90%">90%</div></div>
        </div>
        <div class="exp-bar">
          <span>Managed Service</span>
          <div class="bar-bg"><div class="bar-fill" style="width:81%">81%</div></div>
        </div>
        <div class="exp-bar">
          <span>Pengadaan Barang IT</span>
          <div class="bar-bg"><div class="bar-fill" style="width:50%">50%</div></div>
        </div>
        <div class="exp-bar">
          <span>Social Media & Digital Marketing</span>
          <div class="bar-bg"><div class="bar-fill" style="width:65%">65%</div></div>
        </div>
      </div>
    </div>
  </section>
@endsection
