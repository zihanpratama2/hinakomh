<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#260811">
  <meta name="description" content="Demo pembayaran QRIS dinamis dengan tampilan burgundy premium.">
  <title>Try the QRIS Demo — Zoro Pay</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="/assets/styles.css" rel="stylesheet">
</head>
<body>
  <div class="ambient ambient-one"></div>
  <div class="ambient ambient-two"></div>

  <nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container nav-inner">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#top" aria-label="Zoro Pay home">
        <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
        <span class="brand-name">ZORO<span>PAY</span></span>
      </a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <span class="nav-demo"><span class="live-dot"></span> Try the QRIS Demo</span>
        <a class="nav-docs d-none d-sm-inline-flex" href="/admin.php"><i class="bi bi-sliders"></i> Admin</a>
        <a class="nav-docs d-none d-sm-inline-flex" href="https://casaku.id/docs" target="_blank" rel="noopener noreferrer">
          API Docs <i class="bi bi-arrow-up-right"></i>
        </a>
      </div>
    </div>
  </nav>

  <main id="top" class="container page-shell">
    <section class="hero-copy text-center">
      <div class="eyebrow"><i class="bi bi-shield-check"></i> SIMPLE · FAST · SECURE</div>
      <h1>Bayar dalam <span>satu scan.</span></h1>
      <p>Masukkan nominal, buat QRIS, lalu selesaikan pembayaran dari aplikasi favoritmu.</p>
    </section>

    <section class="payment-layout row justify-content-center align-items-center g-4 g-xl-5" aria-label="Form pembayaran QRIS">
      <div class="col-lg-5 col-xl-4 order-2 order-lg-1">
        <div class="side-copy">
          <div class="side-icon"><i class="bi bi-qr-code-scan"></i></div>
          <h2>Semua jadi<br><span>lebih praktis.</span></h2>
          <p>QRIS dinamis dibuat khusus untuk transaksi kamu. Tinggal scan, cek nominal, dan konfirmasi pembayaran.</p>
          <div class="feature-list">
            <div class="feature-item"><span><i class="bi bi-check2"></i></span><div><strong>Nominal otomatis</strong><small>Format Rupiah tanpa ribet.</small></div></div>
            <div class="feature-item"><span><i class="bi bi-check2"></i></span><div><strong>QRIS dinamis</strong><small>Kode pembayaran unik untuk setiap transaksi.</small></div></div>
            <div class="feature-item"><span><i class="bi bi-check2"></i></span><div><strong>Status real-time</strong><small>Pantau pembayaran secara otomatis.</small></div></div>
          </div>
          <div class="accepted-methods">
            <div class="accepted-title">SCAN QRIS DARI APLIKASI FAVORIT</div>
            <div class="accepted-chips">
              <span>DANA</span><span>GoPay</span><span>OVO</span><span>ShopeePay</span><span>LinkAja</span><span>i.saku</span><span>AstraPay</span>
              <span>BCA mobile</span><span>myBCA</span><span>BRI</span><span>BNI</span><span>Mandiri</span><span>BSI</span><span>Jenius</span><span>CIMB</span><span>Jago</span><span>SeaBank</span><span>blu</span><span>D-Bank PRO</span><span>Allo Bank</span>
            </div>
            <small>Gunakan aplikasi bank atau e-wallet yang mendukung pembayaran QRIS.</small>
          </div>
          <div class="secure-note"><i class="bi bi-lock-fill"></i> Pembayaran diproses melalui Casaku API</div>
        </div>
      </div>

      <div class="col-12 col-md-10 col-lg-7 col-xl-6 order-1 order-lg-2">
        <div class="payment-card">
          <div class="card-topline">
            <div><span class="card-kicker">PAYMENT CHECKOUT</span><h2>Try the QRIS Demo</h2></div>
            <span class="secure-pill"><i class="bi bi-shield-lock-fill"></i> Secure</span>
          </div>

          <div class="character-stage" aria-label="Ilustrasi pendekar pedang berambut hijau">
            <div class="character-glow"></div>
            <img class="zoro-character" src="/assets/zoro.webp" alt="Ilustrasi pendekar pedang berambut hijau" fetchpriority="high">
            <span class="spark spark-a">✦</span><span class="spark spark-b">✧</span>
          </div>

          <form id="paymentForm" novalidate>
            <label for="amountInput" class="form-label amount-label">Masukan Nominal</label>
            <div class="amount-input-wrap">
              <span class="currency-prefix">Rp</span>
              <input id="amountInput" class="form-control amount-input" type="text" inputmode="numeric" autocomplete="off" placeholder="3.000" aria-describedby="amountHelp" required>
              <span class="input-check"><i class="bi bi-wallet2"></i></span>
            </div>
            <div class="d-flex justify-content-between amount-meta">
              <small id="amountHelp">Contoh: 3.000</small>
              <small class="min-note">Masukkan nominal pembayaran</small>
            </div>

            <div class="quick-amounts" aria-label="Pilihan nominal cepat">
              <button class="quick-amount" type="button" data-amount="3000">3.000</button>
              <button class="quick-amount" type="button" data-amount="5000">5.000</button>
              <button class="quick-amount" type="button" data-amount="10000">10.000</button>
              <button class="quick-amount" type="button" data-amount="25000">25.000</button>
            </div>

            <button id="payButton" class="btn pay-button w-100" type="submit">
              <span class="button-label">BAYAR SEKARANG!!</span>
              <i class="bi bi-arrow-right-circle-fill button-arrow"></i>
              <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
            </button>
            <div class="payment-footnote"><i class="bi bi-lightning-charge-fill"></i> Proses instan · Tanpa registrasi</div>
          </form>

          <div id="paymentResult" class="payment-result d-none" aria-live="polite">
            <div class="result-divider"><span></span><small>DETAIL PEMBAYARAN</small><span></span></div>
            <div class="result-heading">
              <div><span class="result-kicker">SCAN QRIS UNTUK MEMBAYAR</span><h3>Menunggu pembayaran</h3></div>
              <span id="statusBadge" class="status-badge"><span class="status-dot"></span> Pending</span>
            </div>
            <div class="qr-frame"><div id="qrCode" class="qr-code" aria-label="QR Code pembayaran"></div></div>
            <div class="qr-hint"><i class="bi bi-camera"></i> Buka aplikasi e-wallet / mobile banking, lalu scan QR di atas.</div>
            <div class="total-row"><span>Total pembayaran</span><strong id="totalAmount">Rp0</strong></div>
            <div class="transaction-row"><span>ID Transaksi</span><div><code id="transactionId">-</code><button id="copyTransaction" type="button" class="copy-button" aria-label="Salin ID transaksi"><i class="bi bi-copy"></i></button></div></div>
            <div class="expiry-row"><i class="bi bi-clock-history"></i> Berlaku selama <strong id="countdown">15:00</strong></div>
            <div id="paidMessage" class="paid-message d-none"><i class="bi bi-check-circle-fill"></i> Pembayaran berhasil diterima. Terima kasih!</div>
            <button id="newPaymentButton" class="btn new-payment-button w-100" type="button"><i class="bi bi-arrow-counterclockwise"></i> Buat transaksi baru</button>
          </div>
        </div>
        <div class="under-card-note"><i class="bi bi-info-circle"></i> Jangan tutup halaman ini sampai status pembayaran terkonfirmasi.</div>
      </div>
    </section>

    <footer class="site-footer">
      <span>© <span id="year"></span> Zoro Pay Demo</span>
      <span><a href="/admin.php">Admin Panel</a> · Powered by <a href="https://casaku.id" target="_blank" rel="noopener noreferrer">Casaku</a></span>
    </footer>
  </main>

  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="appToast" class="toast app-toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex"><div class="toast-body" id="toastMessage">Terjadi kesalahan.</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
  <script src="/assets/app.js"></script>
</body>
</html>
