# Rasio Statistik Pemain FIFA

Website ini dibuat untuk Tugas Besar Analisis Kompleksitas Algoritma. Pengguna dapat menyederhanakan rasio dengan FPB Euclidean, membandingkan atribut dua pemain dari CSV, dan melihat hasil pengukuran metode iteratif serta rekursif. Aplikasi menggunakan PHP dan Laravel.

## Menggunakan website

1. Pada tab **Hitung rasio**, masukkan dua bilangan bulat nonnegatif dan pilih metode. Contohnya, `84 : 60` disederhanakan menjadi `7 : 5` dengan FPB 12.
2. Pada tab **Data pemain**, pilih atau seret file CSV berukuran maksimal 15 MB. Pilih kolom nama, dua kolom angka, dan dua pemain, lalu jalankan perbandingan. Kolom angka harus berisi bilangan bulat nonnegatif.
3. Pada tab **Benchmark**, pilih indeks maksimum 8–40 dan jalankan pengukuran. Grafik dan tabel menampilkan waktu rata-rata per panggilan dalam milidetik. Hasil dapat berubah sesuai beban perangkat.

CSV dibaca di browser. Nilai pemain yang dipilih dikirim ke Laravel untuk dihitung.

## Algoritma Euclidean

Selama `b` belum nol, pasangan `(a, b)` diganti dengan `(b, a % b)`. Setelah `b` nol, nilai `a` adalah FPB. Kedua bilangan dibagi dengan FPB untuk memperoleh rasio paling sederhana. Pasangan `0 : 0` tidak memiliki rasio yang terdefinisi.

Metode iteratif mengulang langkah tersebut dengan `while`. Metode rekursif memanggil fungsi yang sama sampai mencapai kondisi dasar `b = 0`. Untuk masukan positif, kompleksitas waktu keduanya `O(log(min(a, b)))`, dengan jumlah langkah konstan untuk kasus batas seperti `min(a, b) = 1`. Versi rekursif juga memakai tumpukan pemanggilan fungsi.

## Menjalankan secara lokal

Siapkan PHP 8.3 atau lebih baru yang kompatibel dengan Laravel pada `composer.lock`, Composer, dan ekstensi PHP Laravel termasuk `pdo_sqlite`. Buka terminal di folder yang berisi `artisan` dan `composer.json`.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate
php artisan serve
```

Jalankan `key:generate` saat menyiapkan `.env` baru. Jika `.env` lama sudah memiliki `APP_KEY`, lewati langkah itu agar kunci tetap sama. Langkah SQLite berlaku untuk konfigurasi bawaan `.env.example`.

Buka alamat yang muncul di terminal, biasanya `http://127.0.0.1:8000`. Tekan `Ctrl + C` untuk menghentikan server. Tampilan utama memakai CSS dan JavaScript di `public/`. Jika ingin membangun aset Vite bawaan Laravel, jalankan `npm install` dan `npm run build`.

## Struktur proyek

```text
app/Http/Controllers/RatioController.php  Perhitungan, validasi, dan benchmark
routes/web.php                           Rute halaman dan permintaan
resources/views/home.blade.php           Halaman utama
public/css/football.css                  Gaya halaman
public/js/football.js                     Tab, pembacaan CSV, dan grafik
data-pertandingan/                       Berkas CSV
```

Folder dataset memuat CSV FIFA17 hingga FIFA23. Rujukan dataset proyek adalah [FIFA Player Stats Database di Kaggle](https://www.kaggle.com/datasets/bryanb/fifa-player-stats-database). Periksa ketentuan sumber sebelum mendistribusikan data.

## Pengujian

```powershell
php artisan test
```

Untuk memeriksa hasil secara manual, coba `84` dan `60` pada kedua metode. Keduanya seharusnya menghasilkan FPB 12 dan rasio `7 : 5`.

Jangan unggah `.env`, kredensial, atau database lokal. Folder `vendor/` dapat dipasang kembali dengan Composer.
