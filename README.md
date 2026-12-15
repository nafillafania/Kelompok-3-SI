# Kelompok-3-SI 
Pemilihan Suplier Bahan Baku UMKM
Anggota Kelompok :
Nafilla Afania Safitri	     240605110210
Roudhotul Janah	             240605110212
Diva Zahira	Aulia Salsabila  240605110204
Ahmad Zakky Ilyas Fanani	 240605110187


# SPK Pemilihan Supplier

Aplikasi berbasis web untuk membantu proses pemilihan supplier menggunakan metode **Weighted Product (WP)** dan Machine Learning. Sistem ini mengolah data kriteria, bobot, alternatif, serta penilaian untuk menghasilkan peringkat supplier berdasarkan hasil perhitungan.

## Fitur
- Manajemen akun dan hak akses pengguna.
- Pengelolaan kriteria, bobot, dan skala penilaian.
- Pengelolaan data alternatif supplier.
- Pengelolaan nilai alternatif.
- Perhitungan menggunakan metode Weighted Product (WP).
- Hasil perhitungan dan ranking supplier.
- Machine Learning menggunakan Decision Tree dan Backpropagation.
- Dashboard dan laporan hasil perhitungan.

## Teknologi
- PHP
- Laravel
- MySQL
- HTML, CSS, JavaScript
- Composer
- Node.js

## Instalasi

Clone repository:

```bash
git clone https://github.com/nafillafania/Kelompok-3-SI.git
```

Masuk ke direktori project:

```bash
cd Kelompok-3-SI
```

Install dependency:

```bash
composer install
npm install
```

Salin `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database.

Generate application key:

```bash
php artisan key:generate
```

Jalankan migration:

```bash
php artisan migrate --seed
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Pengembang

Kelompok 3  
Program Studi Teknik Informatika  
UIN Maulana Malik Ibrahim Malang

| NIM | Bagian |
|---|---|
| 0187 | Kriteria, bobot, skala, dan pengguna |
| 0204 | Alternatif dan penilaian |
| 0210 | Perhitungan WP, ranking, dan dashboard |
| 0212 | Machine Learning |
