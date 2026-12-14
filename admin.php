<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#260811">
  <title>Admin Panel — Zoro Pay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="/assets/admin.css" rel="stylesheet">
</head>
<body>
  <div class="admin-ambient ambient-a"></div><div class="admin-ambient ambient-b"></div>
  <nav class="admin-nav">
    <a class="admin-brand" href="/index.php"><span class="brand-symbol"><i class="bi bi-lightning-charge-fill"></i></span><span>ZORO<span class="brand-accent">PAY</span><small>ADMIN CONSOLE</small></span></a>
    <a class="back-link" href="/index.php"><i class="bi bi-arrow-left"></i> Kembali ke Demo</a>
  </nav>

  <main class="container admin-shell">
    <section id="loadingView" class="state-card text-center">
      <div class="spinner-border spinner-border-sm text-light" role="status"></div>
      <p class="mb-0 mt-3">Memuat panel admin...</p>
    </section>

    <section id="setupView" class="state-card d-none">
      <div class="section-eyebrow"><i class="bi bi-shield-lock"></i> FIRST TIME SETUP</div>
      <h1>Siapkan admin <span>Zoro Pay.</span></h1>
      <p class="section-desc">Buat akun admin dan masukkan kredensial Casaku. Data sensitif disimpan di server, tidak dikirim ke browser pengunjung.</p>
      <form id="setupForm" class="admin-form">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label" for="setupUsername">Username admin</label><input class="form-control admin-input" id="setupUsername" autocomplete="username" minlength="3" maxlength="32" placeholder="admin" required></div>
          <div class="col-md-6"><label class="form-label" for="setupPassword">Password admin</label><input class="form-control admin-input" id="setupPassword" type="password" autocomplete="new-password" minlength="10" placeholder="Minimal 10 karakter" required></div>
          <div class="col-12"><label class="form-label" for="setupLicense">Casaku License Key</label><input class="form-control admin-input" id="setupLicense" type="password" autocomplete="off" placeholder="Masukkan License Key Casaku" required></div>
          <div class="col-12"><label class="form-label" for="setupQrId">QRIS ID / QR ID</label><input class="form-control admin-input" id="setupQrId" autocomplete="off" placeholder="UUID QRIS dari dashboard Casaku" required></div>
        </div>
        <div class="security-note mt-3"><i class="bi bi-shield-check"></i><span>Pastikan URL admin menggunakan HTTPS saat dipasang online. Jangan bagikan password atau License Key.</span></div>
        <button class="btn admin-primary w-100 mt-4" type="submit"><span class="btn-text">BUAT ADMIN & SIMPAN KONFIGURASI</span><span class="spinner-border spinner-border-sm d-none"></span></button>
      </form>
    </section>

    <section id="loginView" class="state-card d-none">
      <div class="section-eyebrow"><i class="bi bi-person-lock"></i> ADMIN ACCESS</div>
      <h1>Selamat datang <span>kembali.</span></h1>
      <p class="section-desc">Login untuk mengelola API Casaku dan aplikasi sumber notifikasi.</p>
      <form id="loginForm" class="admin-form">
        <div class="mb-3"><label class="form-label" for="loginUsername">Username</label><input class="form-control admin-input" id="loginUsername" autocomplete="username" required></div>
        <div class="mb-3"><label class="form-label" for="loginPassword">Password</label><input class="form-control admin-input" id="loginPassword" type="password" autocomplete="current-password" required></div>
        <button class="btn admin-primary w-100 mt-2" type="submit"><span class="btn-text">LOGIN ADMIN</span><span class="spinner-border spinner-border-sm d-none"></span></button>
      </form>
    </section>

    <section id="dashboardView" class="d-none">
      <div class="dashboard-heading">
        <div><div class="section-eyebrow"><i class="bi bi-sliders"></i> CONTROL CENTER</div><h1>Pengaturan <span>pembayaran.</span></h1><p class="section-desc">Kelola koneksi Casaku, QRIS, dan aplikasi yang dipantau oleh listener.</p></div>
        <button id="logoutButton" class="btn logout-button"><i class="bi bi-box-arrow-right"></i> Logout</button>
      </div>

      <div class="dashboard-stats row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card"><span class="stat-icon"><i class="bi bi-shield-check"></i></span><div><small>API PROVIDER</small><strong>Casaku</strong></div><span id="apiStatus" class="stat-status">Belum dites</span></div></div>
        <div class="col-md-4"><div class="stat-card"><span class="stat-icon"><i class="bi bi-qr-code"></i></span><div><small>METODE</small><strong>QRIS Dinamis</strong></div><span class="stat-status status-on">Aktif</span></div></div>
        <div class="col-md-4"><div class="stat-card"><span class="stat-icon"><i class="bi bi-phone"></i></span><div><small>APP LIST</small><strong id="appCount">20 Aplikasi</strong></div><span class="stat-status status-on">Preset</span></div></div>
      </div>

      <div class="row g-4">
        <div class="col-lg-5">
          <section class="panel-card h-100">
            <div class="panel-heading"><span class="panel-icon"><i class="bi bi-key"></i></span><div><h2>Konfigurasi API</h2><p>Data koneksi akun Casaku</p></div></div>
            <form id="configForm">
              <div class="mb-3"><label class="form-label" for="licenseKey">License Key</label><div class="input-group"><input class="form-control admin-input" id="licenseKey" type="password" autocomplete="new-password" placeholder="Kosongkan untuk tetap memakai key tersimpan"><button class="btn reveal-button" type="button" data-reveal="licenseKey" aria-label="Tampilkan License Key"><i class="bi bi-eye"></i></button></div><div class="field-hint" id="licenseHint">License Key tersimpan akan disamarkan. Isi hanya jika ingin menggantinya.</div></div>
              <div class="mb-3"><label class="form-label" for="qrId">QRIS ID</label><input class="form-control admin-input" id="qrId" autocomplete="off" placeholder="UUID QRIS dari Casaku" required></div>
              <div class="row g-3">
                <div class="col-6"><label class="form-label" for="expiredMinutes">Masa berlaku</label><select class="form-select admin-input" id="expiredMinutes"><option value="5">5 menit</option><option value="10">10 menit</option><option value="15">15 menit</option><option value="30">30 menit</option><option value="60">60 menit</option><option value="120">120 menit</option><option value="1440">24 jam</option></select></div>
                <div class="col-6"><label class="form-label" for="prefix">Prefix transaksi</label><input class="form-control admin-input" id="prefix" maxlength="8" placeholder="ZORO"></div>
              </div>
              <label class="toggle-row mt-3"><span><strong>Kode unik nominal</strong><small>Tambahkan kode unik pada total pembayaran.</small></span><input id="useUniqueCode" type="checkbox" class="form-check-input" checked></label>
              <div class="d-grid gap-2 mt-4"><button class="btn admin-primary" type="submit"><span class="btn-text"><i class="bi bi-floppy"></i> SIMPAN PENGATURAN</span><span class="spinner-border spinner-border-sm d-none"></span></button><button id="testApiButton" class="btn admin-secondary" type="button"><i class="bi bi-plug"></i> TEST KONEKSI CASAKU</button></div>
            </form>
            <div id="testResult" class="test-result d-none" role="status"></div>
          </section>
        </div>

        <div class="col-lg-7">
          <section class="panel-card">
            <div class="panel-heading"><span class="panel-icon"><i class="bi bi-wallet2"></i></span><div><h2>Aplikasi E-Wallet & Bank</h2><p>Pilih sumber notifikasi untuk Casaku Listener</p></div></div>
            <div class="notice-box"><i class="bi bi-info-circle-fill"></i><span><strong>Catatan QRIS:</strong> pelanggan tetap bisa scan satu QRIS yang sama dari aplikasi apa pun yang mendukung QRIS. Daftar di bawah adalah <b>package ID aplikasi sumber notifikasi</b> yang dikirim ke Casaku API, bukan daftar metode scan pelanggan.</span></div>
            <div class="app-toolbar"><div class="app-search"><i class="bi bi-search"></i><input id="appSearch" type="search" placeholder="Cari aplikasi atau bank..."></div><div class="app-actions"><button id="selectAllApps" type="button">Pilih semua</button><button id="clearAllApps" type="button">Hapus pilihan</button></div></div>
            <div class="app-group"><div class="app-group-title"><span><i class="bi bi-wallet2"></i> E-WALLET</span><small>7 aplikasi</small></div><div id="ewalletApps" class="app-grid"></div></div>
            <div class="app-group"><div class="app-group-title"><span><i class="bi bi-bank"></i> BANK & MOBILE BANKING</span><small>13 aplikasi</small></div><div id="bankApps" class="app-grid"></div></div>
            <div class="custom-apps mt-3"><label class="form-label" for="customPackageIds">Package ID tambahan</label><input class="form-control admin-input" id="customPackageIds" placeholder="contoh: com.nama.aplikasi, id.bank.lain"><div class="field-hint">Pisahkan dengan koma. Gunakan package ID Android yang benar dan tersedia di listener Casaku.</div></div>
            <div class="selected-summary mt-3"><i class="bi bi-check2-circle"></i><span><strong id="selectedCount">20</strong> aplikasi dipilih</span></div>
          </section>
        </div>
      </div>
      <div class="admin-footer"><span>© <span id="adminYear"></span> Zoro Pay Admin</span><span>Konfigurasi disimpan di server · Bukan di browser</span></div>
    </section>
  </main>

  <div class="toast-container position-fixed bottom-0 end-0 p-3"><div id="adminToast" class="toast admin-toast" role="alert" aria-live="assertive" aria-atomic="true"><div class="d-flex"><div id="adminToastMessage" class="toast-body">Pesan</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button></div></div></div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/admin.js"></script>
</body>
</html>
