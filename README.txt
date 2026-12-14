ZORO PAY QRIS - VERSI PHP NATIVE UNTUK INFINITYFREE
==================================================

FILE YANG DIUPLOAD
- index.php       : halaman checkout QRIS
- admin.php       : halaman admin dan setup awal
- config.php      : helper PHP backend (tidak berisi License Key)
- admin-api.php   : API admin (login, simpan konfigurasi, tes Casaku)
- generate.php    : generate QRIS Casaku
- status.php      : cek status transaksi
- assets/         : CSS, JavaScript, gambar Zoro
- storage/        : penyimpanan config.json (diblokir dari akses web)

CARA PASANG DI INFINITYFREE
1. Extract ZIP di komputer.
2. Buka InfinityFree > File Manager > htdocs.
3. Upload SEMUA ISI folder project ini ke htdocs, bukan folder induknya.
4. Pastikan file .htaccess ikut terupload. Jika tidak terlihat, aktifkan tampilan hidden files.
5. Buka https://domain-kamu/admin.php.
6. Pada setup pertama, buat username + password admin, masukkan Casaku License Key dan QRIS ID.
7. Setelah masuk dashboard, cek pengaturan aplikasi, lalu klik TEST KONEKSI CASAKU.
8. Buka https://domain-kamu/index.php untuk checkout.

TIDAK PERLU
- npm install
- npm start
- Node.js
- .env

PERSYARATAN HOSTING
- PHP 8.1+ disarankan (gunakan PHP 8.2/8.3 bila tersedia).
- Ekstensi cURL disarankan. Jika cURL tidak tersedia, backend mencoba HTTPS stream (membutuhkan allow_url_fopen dan OpenSSL aktif).
- Folder storage harus bisa ditulis oleh PHP. Jika setup gagal menyimpan konfigurasi,
  cek permission folder storage (umumnya 755; file dibuat 600 bila didukung).
- Gunakan HTTPS/SSL pada domain.

KEAMANAN
- License Key disimpan di storage/config.json pada server, tidak dikirim ke browser.
- Folder storage memiliki .htaccess untuk menolak akses HTTP langsung.
- Password admin disimpan dengan password_hash(), bukan plaintext.
- Sesi admin memakai HttpOnly + SameSite=Strict dan token CSRF.
- Jangan bagikan isi storage/config.json.

INTEGRASI CASAKU
- POST https://api.casaku.id/api/generate/v2/qris
- POST https://api.casaku.id/api/generate/check-status
- GET  https://api.casaku.id/api/profile
- Header autentikasi: x-license-key

Payload QRIS v2 memakai paymentMethod=qris, qr_id, amount, packageIds,
useUniqueCode, expiredInMinutes, qrType=dynamic, useQris=true, dan prefix.

CATATAN
- Paket aplikasi di Admin Panel adalah package ID sumber notifikasi untuk Casaku Listener.
  Pelanggan tetap dapat scan satu QRIS dengan aplikasi bank/e-wallet yang mendukung QRIS.
- Daftar package ID preset harus dicocokkan dengan aplikasi Listener Casaku yang benar-benar
  tersedia dan aktif di perangkat Anda.
- Koneksi live tidak dapat diuji dari paket ini tanpa License Key dan QRIS ID akun pemilik.
- Bila TEST KONEKSI gagal karena cURL, aktifkan ekstensi cURL pada pengaturan PHP hosting.

Dokumentasi Casaku: https://casaku.id/docs
