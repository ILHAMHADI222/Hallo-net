{{-- resources/views/syarat.blade.php --}}
@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hallonet.css') }}">
@endpush

@section('content')
<div class="tc-container">
  <h1>Syarat dan Ketentuan Hallonet</h1>

  <h2>1. Ketentuan Umum</h2>
  <ol>
    <li>Pelanggan wajib menjaga kerahasiaan kredensial (username &amp; password) dan bertanggung jawab atas seluruh aktivitas yang terjadi di bawah akun mereka.</li>
    <li>Hallonet berhak menangguhkan atau menghentikan layanan jika Pelanggan melanggar ketentuan ini atau tidak melakukan pembayaran sesuai waktu yang telah ditentukan.</li>
    <li>Pelanggan harus membayar tagihan sebelum tanggal jatuh tempo: tanggal 26 setiap bulan. Pembayaran setelah jatuh tempo dapat dikenai denda keterlambatan.</li>
    <li>Harga layanan sudah termasuk PPN sesuai regulasi. Hallonet dapat memperbarui harga setelah pemberitahuan 14 hari melalui situs resmi dan email.</li>
    <li>Pembayaran dapat dilakukan melalui transfer bank, e-wallet, atau kartu kredit. Bukti pembayaran wajib dikirimkan ke billing@hallonet.id.</li>
    <li>Layanan internet disediakan 24×7; namun, Hallonet tidak bertanggung jawab atas gangguan yang disebabkan oleh force majeure, pemadaman listrik lokal, atau kerusakan perangkat di sisi Pelanggan.</li>
  </ol>

  <h2>2. Hak dan Kewajiban</h2>
  <ol>
    <li>Hallonet berkewajiban menjaga kualitas jaringan dan segera menanggapi keluhan Pelanggan melalui kontak support.</li>
    <li>Pelanggan berkewajiban menggunakan layanan secara wajar dan tidak untuk kegiatan ilegal seperti hacking, SPAM, atau pembajakan konten berhak cipta.</li>
    <li>Hallonet berhak melakukan pemeliharaan berkala yang dapat menyebabkan layanan offline sementara. Jadwal pemeliharaan akan diinformasikan minimal 48 jam sebelumnya.</li>
    <li>Pelanggan dapat mengajukan permintaan pengembalian deposit hanya jika layanan dibatalkan oleh Hallonet tanpa kesalahan pelanggan.</li>
  </ol>

  <h2>3. Kebijakan Privasi</h2>
  <p>Data pribadi Pelanggan akan disimpan dengan aman dan hanya digunakan untuk keperluan administrasi, penagihan, dan peningkatan layanan. Hallonet tidak akan membagikan data tersebut ke pihak ketiga tanpa izin Pelanggan.</p>

  <h2>4. Perubahan Ketentuan</h2>
  <p>Hallonet dapat mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan mulai berlaku setelah diumumkan di situs resmi dan/atau dikirimkan melalui email kepada Pelanggan.</p>

  <div class="tc-footer">
    &copy; {{ date('Y') }} Hallonet. All Rights Reserved.
  </div>
</div>
@endsection
