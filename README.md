# Rasio Statistik Pemain FIFA

Proyek Tugas Besar Analisis Kompleksitas Algoritma ini menggunakan algoritma Euclidean untuk menyederhanakan rasio statistik pemain sepak bola. Website dibuat dengan PHP dan Laravel.

## Fitur

- Menghitung FPB (GCD) dan menyederhanakan dua bilangan bulat nonnegatif.
- Memilih metode Euclidean iteratif atau rekursif.
- Membandingkan rasio dua pemain berdasarkan atribut dari CSV.
- Mengukur waktu eksekusi kedua metode menggunakan pasangan bilangan Fibonacci.

## Cara kerja

Algoritma Euclidean menghitung sisa pembagian `a % b`, lalu mengganti pasangan `(a, b)` dengan `(b, a % b)` sampai `b` bernilai nol. Nilai `a` terakhir adalah FPB. Misalnya, rasio `84 : 60` memiliki FPB 12 sehingga menjadi `7 : 5`.

Versi iteratif menggunakan perulangan `while`. Versi rekursif memanggil fungsi yang sama dengan pasangan baru hingga mencapai kondisi dasar. Untuk bilangan positif, kompleksitas waktu keduanya adalah `O(log(min(a, b)))`. Versi rekursif juga menggunakan ruang tumpukan untuk pemanggilan fungsi.

## Dataset

Folder `data-pertandingan/` berisi CSV FIFA17, FIFA18, FIFA19, FIFA21, FIFA22, dan FIFA23. Sumber dataset yang digunakan sebagai rujukan proyek adalah [FIFA Player Stats Database di Kaggle](https://www.kaggle.com/datasets/bryanb/fifa-player-stats-database). Periksa ketentuan penggunaan dataset pada halaman sumber sebelum mendistribusikannya.

## Menjalankan proyek

Siapkan PHP 8.3 atau lebih baru, Composer, dan ekstensi PHP yang dibutuhkan Laravel. Konfigurasi bawaan proyek memakai SQLite, jadi pastikan ekstensi `pdo_sqlite` aktif. Node.js dan npm diperlukan jika ingin membangun aset Vite.

Di terminal VS Code, buka folder yang berisi `artisan` dan `composer.json`, lalu jalankan perintah berikut di PowerShell.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -ErrorAction SilentlyContinue
php artisan migrate
php artisan serve
```

Jika `.env` atau `database/database.sqlite` sudah ada, lewati perintah yang membuat file tersebut agar konfigurasi dan data lama tetap tersimpan. Buka alamat yang muncul di terminal, biasanya `http://127.0.0.1:8000`. Tekan `Ctrl + C` untuk menghentikan server.

Jika aset Vite diperlukan, jalankan `npm install` dan `npm run build` dari folder proyek.

## Struktur utama

```text
app/Http/Controllers/RatioController.php  Logika FPB, validasi, dan benchmark
routes/web.php                         Rute halaman dan permintaan
resources/views/home.blade.php         Tampilan utama
public/css/football.css                Gaya tampilan
public/js/football.js                  Interaksi CSV dan grafik
data-pertandingan/                     Dataset CSV
```

Halaman utama memerlukan `resources/views/home.blade.php`. Jika file tampilan dan asetnya belum tersedia di salinan proyek, salin atau gabungkan perubahan frontend terlebih dahulu sebelum membuka halaman utama.

## Pengujian

Jalankan pengujian yang tersedia dengan `php artisan test`. Untuk mencoba perhitungan secara manual, masukkan `84` dan `60`, lalu periksa apakah hasilnya `7 : 5` dengan FPB 12 pada kedua metode.

Jangan unggah `.env` atau kredensial lokal ke GitHub. Dependensi seperti `vendor/` dapat dipasang kembali dengan Composer.
