# TAEKYUNG web ppprototype

## Project Overview
TAEKYUNG web prototype is a Laravel-based website rebuild project that preserves the existing visual design while modernizing the site architecture, navigation, and content management.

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
