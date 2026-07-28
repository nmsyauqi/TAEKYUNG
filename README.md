<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# TAEKYUNG

## Project Overview
TAEKYUNG is a Laravel-based website rebuild project that preserves the existing visual design while modernizing the site architecture, navigation, and content management.

## Goals
- Menyederhanakan navigasi website agar lebih mudah dipakai, khususnya untuk pengguna mobile.
- Mengimplementasikan sistem frontend yang responsif dan cepat menggunakan Laravel + Livewire.
- Membangun backend CMS agar konten dapat dikelola tanpa perlu mengubah kode langsung.

## UI/UX Restructuring
Saat ini navigasi utama memiliki beberapa menu dropdown bertingkat yang membuat pengalaman pengguna kurang nyaman.

Solusi:
- Buat satu halaman utama (Hub Page) untuk menampung kategori besar seperti Company, Facility Tech, dan Products.
- Gabungkan subkategori di dalam halaman tersebut sehingga pengunjung dapat melihat semua pilihan dengan lebih ringkas.
- Kurangi penggunaan dropdown kompleks, tingkatkan aksesibilitas untuk perangkat mobile.

## Technology & Architecture
- Framework: Laravel
- UI interaktif: Livewire
- Frontend tooling: Vite + Tailwind CSS

Pendekatan:
- Tidak merombak desain visual yang sudah ada.
- Fokus pada arsitektur aplikasi: routing, komponen, dan CMS.
- Gunakan Livewire untuk navigasi dinamis dan transisi tanpa reload penuh.

## CMS & Konten Dinamis
Website saat ini bersifat statis, sehingga perubahan konten masih memerlukan update kode.

Target CMS:
- Products: manajemen spesifikasi produk dan suku cadang.
- Partnership: mengelola logo dan informasi mitra.
- News & Articles: modul publikasi berita, pengumuman, dan artikel.
- Company Profile: update visi, misi, dan profil perusahaan.

Fitur utama:
- CRUD (Create, Read, Update, Delete)
- Panel admin untuk manajemen konten mandiri
- Penyajian konten dinamis di frontend

## Roadmap Pengembangan
1. Setup & Replikasi UI (Minggu 1)
   - Siapkan environment lokal.
   - Buat database dan konfigurasi Laravel.
   - Integrasikan desain HTML/CSS ke Blade template.

2. Restrukturisasi Navigasi & Livewire (Minggu 2)
   - Sederhanakan menu navigasi.
   - Bangun Hub Page untuk kategori utama.
   - Implementasikan Livewire untuk transisi halaman dan interaksi cepat.

3. Pembangunan CMS & Pengujian (Minggu 3-4)
   - Buat panel admin untuk Products, News, dan modul lainnya.
   - Uji fungsionalitas dan performa sebelum deploy.

## Catatan
README ini berisi rencana pengembangan dan struktur awal. Dokumentasi lebih lanjut dapat ditambahkan seiring kemajuan proyek.
