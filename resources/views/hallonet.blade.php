@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container hero-content">
            <div class="text">
                <h1>Solusi Layanan Anda</h1>
                <h3>
                    Selamat datang di layanan terbaik kami! Penyedia solusi
                    manajemen IT. Kami berkomitmen untuk memberikan layanan
                    terkelola terbaik yang mendukung pertumbuhan dan
                    keberlanjutan bisnis Anda.
                </h3>
                <a class="btn" href="{{ url('/kontak') }}">Get Started</a>
            </div>
            <div class="image">
                <img src="https://hallonet.id/wp-content/uploads/2022/10/about-img-1.jpeg" alt="About Image" />
            </div>
        </div>
    </section>

    <section class="section-about">
        <div class="container">
            <div class="image">
                <img src="https://hallonet.id/wp-content/uploads/2024/01/001-1024x1024.png" alt="Tentang Hallonet" />
            </div>
            <div class="text">
                <h4>
                    Kami adalah mitra andal di dunia teknologi. Sebagai penyedia Layanan Pengelolaan Terkelola, misi kami adalah menyediakan solusi IT yang efisien, aman, dan terpercaya. Dengan tim berpengalaman kami, kami berkomitmen untuk mengoptimalkan operasional teknologi bisnis Anda. Temukan keunggulan layanan kami dan percayakan masa depan digital Anda kepada kami
                </h4>
            </div>
        </div>
    </section>

    <section class="section-services">
        <div class="container">
            <h2>Produk & Layanan Kami</h2>
            <div class="service-boxes">
                <div class="service-box">
                    <h3><a href="{{ url('/layanan-kami') }}">Internet Service</a></h3>
                    <p>Menyediakan akses jaringan internet terpercaya untuk individu maupun perusahaan yang menggunakan kabel fiber optic</p>
                </div>
                <div class="service-box">
                    <h3><a href="{{ url('/layanan-kami') }}">Integrator Sistem</a></h3>
                    <p>Layanan melakukan analisis suatu sistem dan program berbasis TI di suatu organisasi atau perusahaan</p>
                </div>
                <div class="service-box">
                    <h3><a href="{{ url('/layanan-kami') }}">Managed Service</a></h3>
                    <p>Layanan menyediakan pengelolaan manajemen dan pemeliharaan teknis serta memberikan solusi untuk menjawab kebutuhan anda</p>
                </div>
                <div class="service-box">
                    <h3><a href="{{ url('/layanan-kami') }}">Partnership</a></h3>
                    <p>Penyedia layanan manajemen yang dikelola adalah kerjasama strategis antara penyedia layanan manajemen dan penyedia layanan internet</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pricing">
        <div class="container">
            <h2 class="section-title">Temukan Harga Terbaik</h2>
            <div class="pricing-cards">
                @foreach ([
                    ['speed' => '15 Mbps', 'price' => 'Rp 168rb', 'desc' => 'Up to 15 Mbps'],
                    ['speed' => '30 Mbps', 'price' => 'Rp 218rb', 'desc' => 'Up to 30 Mbps'],
                    ['speed' => '50 Mbps', 'price' => 'Rp 260rb', 'desc' => 'Up to 50 Mbps'],
                    ['speed' => '100 Mbps', 'price' => 'Rp 320rb', 'desc' => 'Up to 100 Mbps']
                ] as $paket)
                    <div class="pricing-card">
                        <h3>{{ $paket['speed'] }}</h3>
                        <p class="price">{{ $paket['price'] }} <span>/bulan</span></p>
                        <ul>
                            <li>✔️ Unlimited Bandwidth</li>
                            <li>✔️ IP Dynamic Private</li>
                            <li>✔️ Kecepatan {{ $paket['desc'] }}</li>
                            <li>✔️ 24/7 CS support</li>
                        </ul>
                        <a href="#" class="btn-green">DAFTAR SEKARANG</a>
                    </div>
                @endforeach
            </div>
            <p class="tax-note">* Harga termasuk PPN</p>
        </div>
        <div class="pricing-card-landscape">
            <h2 class="title">Dedicated</h2>
            <p class="price">Mulai dari <strong>5jt</strong><span>/ bulan</span></p>
            <ul class="features">
                <li>✅ Koneksi tanpa gangguan untuk aktivitas online Anda</li>
                <li>✅ Layanan pelanggan 24/7</li>
                <li>✅ Solusi fleksibel sesuai kebutuhan</li>
            </ul>
            <a href="{{ url('/kontak') }}" class="cta-button">HUBUNGI KAMI</a>
        </div>
    </section>

    <section class="consult-card">
        <div class="container">
            <div class="consult-flex">
                <div class="consult-text">
                    <h2>Ingin Konsultasi dengan Tim Kami ?</h2>
                    <a href="https://wa.me/628123456789" class="consult-btn">
                        <i class="fa-brands fa-whatsapp"></i> Contact
                    </a>
                </div>
                <div class="consult-img bounce">
                    <img src="https://hallonet.id/wp-content/uploads/2023/05/Man-Top.webp" alt="Consult Character" />
                </div>
            </div>
        </div>
    </section>
@endsection
