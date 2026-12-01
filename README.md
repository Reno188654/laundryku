## Agentic Development
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo"></a></p>

# LaundryKu

Aplikasi sistem manajemen dan operasional jasa laundry berbasis web yang dibangun menggunakan framework **Laravel**.

## Fitur Utama

- **Manajemen Pelanggan:** Pencatatan data dan riwayat transaksi pelanggan.
- **Manajemen Layanan & Paket:** Pengaturan jenis cucian (kiloan, satuan, ekspres) beserta tarifnya.
- **Transaksi & Status Cucian:** Pencatatan pesanan masuk, pelacakan status pengerjaan (diproses, selesai, diambil), serta cetak nota.
- **Laporan Keuangan:** Rekapitulasi pendapatan harian dan bulanan.

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Laragon / XAMPP (untuk lingkungan pengembangan lokal)

## Cara Instalasi di Lokal

1. **Clone repository ini:**
   ```bash
   git clone https://github.com
   cd laundryku
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Konfigurasi file `.env`:**
   Salin file `.env.example` menjadi `.env` (jika belum tersedia), lalu sesuaikan nama database pada bagian `DB_DATABASE`:
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi Database:**
   ```bash
   php artisan migrate
   ```

6. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di alamat `http://127.0.0.1:8000` (atau `http://laundryku.test` jika menggunakan Laragon).

## Lisensi

Proyek ini dikembangkan untuk kebutuhan pengelolaan usaha laundry dan menggunakan kerangka kerja [Laravel](https://laravel.com) yang berlisensi [MIT](https://opensource.org/licenses/MIT).

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
