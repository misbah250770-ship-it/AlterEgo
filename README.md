# AlterEgo

**AlterEgo** adalah Portal Edukasi Interaktif Berbasis Web untuk bidang IT (pemrograman, web development, database, jaringan komputer, keamanan siber, dan AI/data).

---

## Fitur Utama

- **Identitas Visual Dual-Side (Merah Dominan + Mode Gelap/Terang):** Desain glassmorphism sudut membulat (`rounded-3xl`), ghost serif `ALTEREGO`, objek 3D interaktif (**Three.js**) dengan fallback SVG & dukungan `prefers-reduced-motion`, animasi scroll sinematik (**GSAP + ScrollTrigger**), serta toggle *Mode Alter* (Pembelajar vs Ahli).
- **Layar Pembuka & Musik Latar Persisten ("What If I Call"):** Layar pembuka satu kali per sesi dengan fade-in volume 2 detik, pemutar mengambang permanen di pojok kiri bawah lengkap dengan equalizer **Web Audio API `AnalyserNode`**, dan navigasi **Turbo Drive** agar musik tidak terputus saat pindah halaman.
- **Pembelajaran Interaktif:**
  - Katalog kursus dengan pencarian, filter kategori/level/bahasa, dan pengurutan.
  - Pelajaran berbasis Markdown aman (`League\CommonMark`) dengan blok kode dan **Code Playground** HTML/CSS/JS di dalam `<iframe sandbox="allow-scripts">`.
  - Kuis interaktif (pilihan ganda, benar/salah, isian singkat) + **Mode Alter Ego** di akhir modul (XP ganda & badge khusus).
  - Dek **Flashcard** 3D flip dengan jadwal *spaced repetition* (Sulit/Sedang/Mudah).
  - **Sertifikat PDF** otomatis (`barryvdh/laravel-dompdf`) setelah menyelesaikan 100% pelajaran kursus.
- **Gamifikasi, Forum & Notifikasi:** Sistem XP, level, streak harian, 8 badge otomatis, leaderboard mingguan & sepanjang masa, forum diskusi dengan upvote, jawaban terbaik, laporan moderasi, dan notifikasi dalam aplikasi.
- **3 Peran + Otorisasi Policy:** Siswa (`student`), Guru (`teacher` dengan persetujuan Admin + analitik soal paling sering salah + CRUD kurikulum), dan Admin (`admin` manajemen pengguna, kursus, kategori, laporan, pengaturan).
- **Lokalisasi Penuh (ID / EN):** Semua teks antarmuka menggunakan file terjemahan (`lang/id/ui.php`, `lang/en/ui.php`) dan seluruh konten kursus tersedia dalam dua bahasa.

---

## Persyaratan Lokal

- PHP >= 8.2 (disarankan PHP 8.3+)
- Composer 2.x
- Node.js >= 20 & npm
- MySQL 8.0+ / MariaDB 10.6+

---

## Cara Menjalankan Secara Lokal

1. **Salin konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan kredensial database MySQL di `.env` (`DB_DATABASE=alterego`, `DB_USERNAME=root`, `DB_PASSWORD=...`).

2. **Buat database MySQL:**
   ```sql
   CREATE DATABASE alterego CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Instal dependensi & generate key:**
   ```bash
   composer install
   npm install
   php artisan key:generate
   ```

4. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend & jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser Anda.

---

## File Audio Latar ("What If I Call")

Aplikasi mencari file audio di:

```text
public/audio/what-if-i-call.mp3
```

- Jika file tersedia di lokasi tersebut, layar pembuka dan pemutar audio pojok kiri bawah aktif secara otomatis.
- Jika file belum diletakkan (atau dihapus), aplikasi tetap berjalan normal tanpa error dan kontrol musik otomatis disembunyikan.

---

## Akun Demo (Seeder)

| Peran | Email | Password |
|---|---|---|
| **Admin** | `admin@alterego.test` | `AlterEgo!Admin2026` |
| **Guru 1** | `guru1@alterego.test` | `AlterEgo!2026` |
| **Guru 2** | `guru2@alterego.test` | `AlterEgo!2026` |
| **Siswa 1..10** | `siswa1@alterego.test` .. `siswa10@alterego.test` | `AlterEgo!2026` |

---

## Menjalankan Pengujian (Tests)

```bash
php artisan test
```

Test mencakup autentikasi, registrasi siswa & pengajuan guru, otorisasi per peran/Policy, penilaian kuis & Mode Alter Ego (2x XP), perhitungan XP & badge, penerbitan sertifikat PDF, spaced repetition flashcard, sanitasi XSS forum, dan pergantian bahasa ID/EN.

---

## Catatan Keputusan Teknis

1. **Navigasi Tanpa Putus Audio:** Menggunakan `@hotwired/turbo` dengan atribut `data-turbo-permanent` pada `#alterego-audio-dock` dan `#alterego-splash` sehingga musik tidak pernah me-restart saat berpindah halaman.
2. **Lokalisasi Konten Kurikulum:** Menggunakan kolom bilingual (`*_id` / `*_en`) dengan trait `HasLocalizedAttributes` agar query MySQL cepat tanpa join tambahan.
3. **Grafik Dashboard Tanpa CDN:** Grafik aktivitas 7 hari pada Dashboard Siswa dan Admin dibangun dengan CSS/DOM bar chart responsif agar selalu tampil konsisten secara offline maupun di Edge.
4. **Laravel Version:** Dibangun dengan Laravel 12.x (`php: ^8.2`) dan Laravel Breeze Blade stack, kompatibel dengan runtime Wasmer `php/php =8.3.4`.
