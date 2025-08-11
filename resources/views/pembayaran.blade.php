{{-- resources/views/pembayaran.blade.php --}}
@extends('layouts.app')

@section('title', 'Pembayaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hallonet.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/payment-modal.css') }}">
<style>
  .method-logos{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
  .method-logos img{height:32px;border:1px solid #e5e7eb;border-radius:8px;padding:6px;background:#fff;cursor:pointer}
  .method-logos img.selected{outline:2px solid #ff9800;border-color:#ff9800}
  .method-group{display:flex;align-items:center;justify-content:space-between;padding:12px 8px;border-radius:10px;cursor:pointer}
  .method-group.selected{background:#fff7ed;border:1px solid #ffedd5}
  .divider-horizontal{height:1px;background:#eee;margin:10px 0}
  .modal.hidden{display:none}
  .btn-green.fullwidth{width:100%}

  /* Review Modal */
  #review-modal .modal-content{max-width:520px}
  .summary-row{display:flex;justify-content:space-between;margin:8px 0}
  .summary-total{font-weight:700;font-size:1.1rem}
  .summary-muted{color:#6b7280}
  .method-chosen{display:flex;align-items:center;gap:10px;margin-bottom:8px}
  .method-chosen img{height:28px;border-radius:6px;border:1px solid #eee;padding:4px;background:#fff}
</style>
@endpush

@section('content')
  {{-- 1) Form Cek Pembayaran --}}
  <div class="checker-form">
    <h1 class="payment-title text-center">Cek Pembayaran</h1>
    <form id="check-form" class="flex-form">
      <label for="customer_id">ID Pelanggan:</label>
      <input type="text" id="customer_id" name="customer_id" required>
      <button type="submit" class="btn-check">Cek</button>
    </form>
    <div id="loader" class="loader">Mengecek detail…</div>
  </div>

  {{-- 2) Detail Tagihan --}}
  <div class="result-container">
    <div id="result-card" class="result-card">
      <h2>Detail Tagihan</h2>
      <ul>
        <li><strong>ID Pelanggan:</strong> <span id="rc-id"></span></li>
        <li><strong>Nama:</strong> <span id="rc-name"></span></li>
        <li><strong>Paket:</strong> <span id="rc-package"></span></li>
        <li><strong>Alamat:</strong> <span id="rc-address"></span></li>
        <li><strong>Jumlah:</strong> Rp <span id="rc-amount"></span></li>
      </ul>
      <button id="btn-pay" class="btn-green">Bayar Sekarang</button>
    </div>
  </div>

  {{-- 3) Kartu Harga --}}
  <section class="section-pricing">
    <div class="container">
      <h2 class="section-title">Temukan Harga Terbaik</h2>
      <div class="pricing-cards">
        @foreach($packages as $paket)
          <div class="pricing-card">
            <h3>{{ $paket['speed'] }}</h3>
            <p class="price">{{ $paket['label'] }} <span>/bulan</span></p>
            <ul>
              <li>✔️ Unlimited Bandwidth</li>
              <li>✔️ IP Dynamic Private</li>
              <li>✔️ Kecepatan</li>
              <li>✔️ 24/7 CS support</li>
            </ul>
          </div>
        @endforeach
      </div>
      <p class="tax-note">* Harga termasuk PPN</p>
    </div>
  </section>

  {{-- 4) Modal Pilih Metode (logo & channel dari Tripay) --}}
  <div id="payment-modal" class="modal hidden">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
      <button class="modal-close">&times;</button>
      <h3>Pilih Metode Pembayaran</h3>

      @php $groupIndex = 0; @endphp
      @forelse($grouped ?? [] as $title => $items)
        <div class="method-group" data-group-index="{{ $groupIndex }}">
          <div class="method-info" style="flex:1">
            <h4>{{ $title }}</h4>
            <div class="method-logos">
              @foreach($items as $ch)
                <img
                  src="{{ $ch['icon'] }}"
                  alt="{{ $ch['name'] }}"
                  title="{{ $ch['name'] }}"
                  loading="lazy"
                  data-code="{{ $ch['code'] }}"
                  data-name="{{ $ch['name'] }}"
                  data-fee-flat="{{ $ch['fee_flat'] ?? 0 }}"       {{-- butuh patch di controller --}}
                  data-fee-percent="{{ $ch['fee_percent'] ?? 0 }}" {{-- butuh patch di controller --}}
                >
              @endforeach
            </div>
          </div>
          <span class="arrow">›</span>
        </div>
        @php $groupIndex++; @endphp
        @if(!$loop->last)
          <div class="divider-horizontal"></div>
        @endif
      @empty
        <p>Metode pembayaran belum tersedia. Coba beberapa saat lagi.</p>
      @endforelse

      <button id="modal-pay-now" class="btn-green fullwidth" disabled>Lanjutkan</button>
    </div>
  </div>

  {{-- 5) Modal Ringkasan Pembayaran (baru) --}}
  <div id="review-modal" class="modal hidden">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
      <button class="modal-close review-close">&times;</button>
      <h3>Ringkasan Pembayaran</h3>

      <div class="method-chosen">
        <img id="rv-method-icon" src="" alt="">
        <div>
          <div id="rv-method-name" style="font-weight:600"></div>
          <div class="summary-muted" id="rv-expiry-note"></div>
        </div>
      </div>

      <div class="summary-row">
        <span>Tagihan</span>
        <span>Rp <span id="rv-amount">0</span></span>
      </div>
      <div class="summary-row">
        <span>Biaya admin</span>
        <span>Rp <span id="rv-fee">0</span> <span class="summary-muted" id="rv-fee-breakdown"></span></span>
      </div>
      <div class="summary-row summary-total">
        <span>Total dibayar</span>
        <span>Rp <span id="rv-total">0</span></span>
      </div>

      <div class="summary-muted" style="margin-top:8px">
        Batas waktu pembayaran: <span id="rv-expiry"></span>
      </div>

      <div style="display:flex; gap:10px; margin-top:16px">
        <button type="button" class="btn-green" id="rv-back" style="background:#9CA3AF">Kembali</button>
        <button type="button" class="btn-green" id="rv-confirm">Konfirmasi & Lanjutkan</button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form     = document.getElementById('check-form');
  const loader   = document.getElementById('loader');
  const card     = document.getElementById('result-card');

  const modal    = document.getElementById('payment-modal');
  const closeBtn = modal.querySelector('.modal-close');
  const backdrop = modal.querySelector('.modal-backdrop');
  const payNowBtn= document.getElementById('modal-pay-now');

  const review   = document.getElementById('review-modal');
  const rvClose  = review.querySelector('.review-close');
  const rvBackdrop = review.querySelector('.modal-backdrop');
  const rvBack   = document.getElementById('rv-back');
  const rvConfirm= document.getElementById('rv-confirm');

  const rvAmount = document.getElementById('rv-amount');
  const rvFee    = document.getElementById('rv-fee');
  const rvFeeBreakdown = document.getElementById('rv-fee-breakdown');
  const rvTotal  = document.getElementById('rv-total');
  const rvExpiry = document.getElementById('rv-expiry');
  const rvExpiryNote = document.getElementById('rv-expiry-note');
  const rvMethodName = document.getElementById('rv-method-name');
  const rvMethodIcon = document.getElementById('rv-method-icon');

  const EXP_HOURS = 24; // lama kadaluarsa (harus sama dengan yang dipakai server)
  const rupiah = n => (n||0).toLocaleString('id-ID');

  let lastData = null;
  let selected = null; // {code, name, icon, feeFlat, feePercent}

  // --- 1) Cek pelanggan
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const id = form.customer_id.value.trim();
    if (!id) return form.customer_id.focus();

    card.style.display = 'none';
    loader.style.display = 'block';

    try {
      const res = await fetch("/ajax/check", {
        method: 'POST',
        headers: {
          'Content-Type':'application/json',
          'Accept':'application/json',
          'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        credentials:'same-origin',
        body: JSON.stringify({ customer_id: id })
      });
      const json = await res.json();
      if (json.status !== 'success') throw new Error(json.message || 'Gagal cek pelanggan');
      lastData = json.data;

      document.getElementById('rc-id').textContent      = lastData.customer_id || '';
      document.getElementById('rc-name').textContent    = lastData.name || '';
      document.getElementById('rc-package').textContent = lastData.package || '';
      document.getElementById('rc-address').textContent = lastData.address || '';
      document.getElementById('rc-amount').textContent  = (lastData.amount || 0).toLocaleString('id-ID');

      loader.style.display = 'none';
      card.style.display = 'block';
      card.scrollIntoView({ behavior:'smooth' });
    } catch(err) {
      loader.style.display = 'none';
      alert('Error Cek: ' + err.message);
      console.error(err);
    }
  });

  // --- 2) Modal pilih metode open/close
  document.getElementById('btn-pay').addEventListener('click', () => {
    selected = null;
    payNowBtn.disabled = true;
    modal.querySelectorAll('.method-group').forEach(g => g.classList.remove('selected'));
    modal.querySelectorAll('.method-logos img').forEach(i => i.classList.remove('selected'));
    modal.classList.remove('hidden');
  });
  const closeModal = () => modal.classList.add('hidden');
  closeBtn.addEventListener('click', closeModal);
  backdrop.addEventListener('click', closeModal);

  // --- 3) Pilih channel (klik logo)
  modal.querySelectorAll('.method-logos img').forEach(img => {
    img.addEventListener('click', (ev) => {
      modal.querySelectorAll('.method-logos img').forEach(i => i.classList.remove('selected'));
      img.classList.add('selected');

      const parentGroup = ev.target.closest('.method-group');
      modal.querySelectorAll('.method-group').forEach(g => g.classList.remove('selected'));
      if (parentGroup) parentGroup.classList.add('selected');

      selected = {
        code: img.dataset.code,       // ex: BRIVA, BCAVA, QRISC, ALFAMART
        name: img.dataset.name,
        icon: img.getAttribute('src'),
        feeFlat: parseInt(img.dataset.feeFlat || '0', 10),
        feePercent: parseFloat(img.dataset.feePercent || '0'),
      };
      payNowBtn.disabled = !selected?.code;
    });
  });

  // --- 4) Lanjut → buka REVIEW modal (hitung fee & total)
  payNowBtn.addEventListener('click', async () => {
    if (!lastData) return alert('Silakan cek pelanggan dulu.');
    if (!selected?.code) return alert('Pilih metode pembayaran terlebih dahulu.');

    const amount = parseInt(lastData.amount || 0, 10);
    const feePercentAmount = Math.round(amount * (selected.feePercent / 100));
    const fee = (selected.feeFlat || 0) + (feePercentAmount || 0);
    const total = amount + fee;

    // expiry
    const expireAt = new Date(Date.now() + EXP_HOURS*60*60*1000);
    const fmt = new Intl.DateTimeFormat('id-ID', {
      dateStyle: 'medium', timeStyle: 'short'
    }).format(expireAt);

    // isi UI
    rvMethodName.textContent = selected.name || selected.code;
    rvMethodIcon.src = selected.icon || '';
    rvAmount.textContent = rupiah(amount);
    rvFee.textContent = rupiah(fee);
    rvFeeBreakdown.textContent = `(${rupiah(selected.feeFlat || 0)} + ${selected.feePercent || 0}% dari tagihan)`;
    rvTotal.textContent = rupiah(total);
    rvExpiry.textContent = fmt;
    rvExpiryNote.textContent = `Waktu bayar maks. ${EXP_HOURS} jam`;

    // tampilkan review modal
    review.classList.remove('hidden');
  });

  const closeReview = () => review.classList.add('hidden');
  rvClose.addEventListener('click', closeReview);
  rvBackdrop.addEventListener('click', closeReview);
  rvBack.addEventListener('click', () => {
    // tutup review, kembali ke pilihan metode
    closeReview();
  });

  // --- 5) Konfirmasi & lanjut → request pay_url Tripay
  rvConfirm.addEventListener('click', async () => {
    if (!lastData || !selected?.code) return;

    const payload = {
      order_id: `${lastData.customer_id}-${Date.now()}`,
      gross_amount: lastData.amount,      // server boleh override
      customer_name: lastData.name || '',
      customer_email: lastData.email || '',
      customer_phone: lastData.phone || '',
      channel_code: selected.code,
    };

    try {
      const res = await fetch("/ajax/token", {
        method: 'POST',
        headers: {
          'Content-Type':'application/json',
          'Accept':'application/json',
          'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        credentials:'same-origin',
        body: JSON.stringify(payload)
      });
      const data = await res.json();

      if (!res.ok) {
        alert('Gagal membuat transaksi: ' + (data.message || 'Unknown'));
        console.group('Tripay Debug');
        console.log('HTTP', res.status);
        console.dir(data.debug || data);
        console.groupEnd();
        return;
      }

      if (data.status === 'success' && data.pay_url) {
        window.location = data.pay_url;   // ke halaman pembayaran Tripay
      } else {
        alert('URL pembayaran tidak tersedia.');
        console.dir(data);
      }
    } catch (err) {
      alert('Kesalahan jaringan: ' + err.message);
      console.error(err);
    } finally {
      closeReview();
      closeModal();
    }
  });
});
</script>
@endpush
