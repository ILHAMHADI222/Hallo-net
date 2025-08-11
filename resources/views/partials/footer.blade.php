<footer class="site-footer">
  <div class="footer-top container">
    <!-- Column 1: Logo & Contact -->
    <div class="footer-col contact-col">
      <a href="{{ route('home') }}">
        <img src="https://hallonet.id/wp-content/uploads/2023/06/hallo-net-orange-2048x519.png"
             alt="Hallonet" class="footer-logo">
      </a>
      <ul class="contact-list">
        <li><i class="fas fa-map-marker-alt"></i> Ruko Nirmala Square M6 Jl. Yos Sudarso, Kota Tegal</li>
        <li><i class="fas fa-phone"></i> 0283 – 3334030</li>
        <li><i class="fas fa-mobile-alt"></i> 088220235758</li>
        <li><i class="fas fa-envelope"></i> info@hallonet.id</li>
        <li><i class="fas fa-envelope"></i> sales@hallonet.id</li>
      </ul>
    </div>

    <!-- Column 2: Navigation -->
    <div class="footer-col nav-col">
      <h4>Halaman</h4>
      <ul class="footer-nav">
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
            Syarat &amp; Ketentuan
          </a>
        </li>
        <li>
          <a href="{{ route('kontak') }}"
             class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            Kontak
          </a>
        </li>
      </ul>
    </div>

    <!-- Column 3: CTA -->
    <div class="footer-col cta-col">
      <h4>Info Lanjut?</h4>
      <p>Kami ingin mendengar dari Anda!<br>Kirim pesan atau hubungi kami</p>
      <a href="https://wa.me/088220235758" class="btn-whatsapp">
        <i class="fab fa-whatsapp"></i> Hubungi Kami
      </a>
    </div>
  </div>

  <!-- Footer bottom -->
  <div class="footer-bottom">
    <p>Copyright © {{ date('Y') }} PT Indodata Solusi Persada. All Rights Reserved</p>
  </div>
</footer>
