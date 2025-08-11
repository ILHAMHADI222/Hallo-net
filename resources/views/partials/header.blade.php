<!-- resources/views/partials/header.blade.php -->
<header class="site-header">
  <div class="container nav-wrap">
    <a href="{{ route('home') }}">
      <img src="https://hallonet.id/wp-content/uploads/2023/06/hallo-net-orange.png"
           alt="Hallonet Logo" class="logo" />
    </a>

    <div class="nav-toggle" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </div>

    <nav class="main-nav">
      <ul>
        <li>
          <a href="{{ route('home') }}"
             class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Beranda
          </a>
        </li>
        <li>
          <a href="{{ route('about') }}"
             class="{{ request()->routeIs('about') ? 'active' : '' }}">
            Tentang Kami
          </a>
        </li>
        <li>
          <a href="{{ route('pembayaran') }}"
             class="{{ request()->routeIs('pembayaran') ? 'active' : '' }}">
            Pembayaran
          </a>
        </li>
        <li>
          <a href="{{ route('terms') }}"
             class="{{ request()->routeIs('terms') ? 'active' : '' }}">
            Syarat & Ketentuan
          </a>
        </li>
        <li>
          <a href="{{ route('kontak') }}"
             class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            Kontak
          </a>
        </li>
      </ul>
    </nav>
  </div>
</header>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.nav-toggle');
    const nav    = document.querySelector('.main-nav');
    toggle?.addEventListener('click', ()=> nav.classList.toggle('open'));
  });
</script>
@endpush
