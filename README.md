# Sounds of Downtown 2026 — Web Registrasi & Tiket

## Struktur
```
├── config.php              # Konfigurasi database & aplikasi
├── index.php                # Entry point (redirect otomatis)
├── register.php             # Halaman registrasi
├── process_register.php     # Backend proses registrasi + validasi
├── tiket.php                 # Halaman tiket digital + barcode
├── logout_tiket.php          # Hapus sesi tiket (untuk daftar peserta lain)
├── database/
│   └── schema.sql            # Struktur database (import ini dulu)
└── assets/
    └── css/style.css         # Tampilan
```

## Cara Menjalankan (XAMPP / Laragon)

1. Salin folder `sod-registration` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin, import file `database/schema.sql`. Ini akan membuat
   database `sod_festival` beserta tabel `peserta`.
3. Cek `config.php` — sesuaikan `DB_USER` / `DB_PASS` jika MySQL Anda
   memakai password.
4. Akses `http://localhost/sod-registration/` di browser.

## Alur Aplikasi
1. **register.php** — pengunjung mengisi NIK (16 digit), Nama Lengkap,
   Email, dan memilih DAY 1 / DAY 2, lalu klik "Cetak Tiket".
2. **process_register.php** — memvalidasi input, mengecek NIK belum
   terdaftar, lalu menyimpan ke tabel `peserta` menggunakan *prepared
   statement* (PDO) sehingga aman dari SQL Injection.
3. **tiket.php** — menampilkan tiket digital berisi data peserta, dengan
   NIK yang dirender menjadi barcode (CODE128) memakai library JsBarcode,
   dan tombol "Download Tiket" untuk menyimpan tiket sebagai gambar PNG
   (memakai html2canvas). Jika NIK yang sama daftar ulang, sistem akan
   menampilkan tiket yang sudah ada, bukan membuat entri baru.

## Aset gambar (assets/img)
Halaman sekarang memakai potongan gambar asli dari bahan yang Anda kirim,
bukan rekonstruksi CSS:
- `hero-banner.png`, `confetti-strip.png`, `sponsors-strip.png`,
  `footer-logo.png`, `side-border.png` — dipotong dari `Halaman_Regist.jpg`.
- `ticket-frame.png` — file `tiket.png` Anda, diputar 90° agar orientasinya
  vertikal (panel data di atas, panel barcode di bawah) sesuai
  `Halaman_Tiket.jpg`.
- `ticket-logo.png` — dipotong dari `Halaman_Tiket.jpg`.
- `day1.png`, `day2.png` — file `ButtonDay1.png` / `ButtonDay2.png` Anda,
  dipakai langsung sebagai tombol pilihan hari (radio button
  bergambar; opsi yang dipilih ditandai dengan highlight putih).

Field NIK/Nama/Email/Barcode di `tiket.php` diposisikan **di atas**
`ticket-frame.png` memakai `position: absolute` dengan koordinat dalam
persen, supaya otomatis mengikuti proporsi gambar di ukuran layar
berapa pun. Kalau posisi tulisan meleset sedikit dari bingkai tiket
setelah Anda coba di browser (misalnya karena tiket.png diedit ulang),
titik yang perlu disetel ada di `.t-nik`, `.t-nama`, `.t-email`,
`.t-day`, `.t-barcode`, `.t-code` pada `assets/css/style.css`.

## Catatan lain
- Barcode & tombol download berjalan di sisi browser (JsBarcode +
  html2canvas dimuat dari CDN), jadi tidak perlu library PHP tambahan.
- Kode tiket saat ini = NIK peserta (sesuai contoh desain yang Anda
  kirim). Jika Anda ingin kode tiket acak/terpisah dari NIK, tinggal
  ubah baris generate `kode_tiket` di `process_register.php`.
- Belum ada halaman admin/login — jika perlu (misalnya untuk melihat
  daftar semua peserta terdaftar atau verifikasi tiket di pintu masuk),
  saya bisa tambahkan `admin.php` atau `scan.php` terpisah.
