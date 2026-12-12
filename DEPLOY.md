# Panduan Deploy **AlterEgo** ke Wasmer Edge

Panduan ini disusun langkah demi langkah untuk pemula agar **AlterEgo** dapat berjalan di **Wasmer Edge** (`*.wasmer.app`).

---

## 1. Memahami Arsitektur Produksi (Penting!)

Filesystem di **Wasmer Edge** bersifat *read-only / ephemeral* (tidak permanen antar-request/redeploy). Oleh karena itu, perhatikan hal berikut:

1. **Database wajib MySQL eksternal:** Jangan gunakan SQLite di produksi. Gunakan layanan MySQL serverless seperti **TiDB Cloud Serverless** (gratis & kompatibel MySQL), PlanetScale, atau Aiven.
2. **Session & Cache:** Gunakan `SESSION_DRIVER=database` dan `CACHE_STORE=database` (sudah diatur di `.env.production.example` dan `app.yaml`).
3. **Log:** Gunakan `LOG_CHANNEL=stderr` agar log dapat dibaca dari dashboard Wasmer dan tidak menulis ke filesystem read-only.
4. **Upload Pengguna (Avatar):** Untuk lingkungan produksi permanen, atur `AVATAR_DISK=s3` dengan bucket S3-compatible (Cloudflare R2, AWS S3, atau MinIO) pada `config/filesystems.php`.
5. **Aset Statis & Audio:** Hasil build Vite (`public/build/`) dan musik latar (`public/audio/what-if-i-call.mp3`) wajib sudah ada di folder `public/` sebelum proses deploy.

---

## 2. Persiapan File Konfigurasi (Sudah Disediakan)

Di root proyek sudah disiapkan:
- `wasmer.toml` — Memuat dependensi `"php/php" = "=8.3.4"`, memetakan `.` ke `/app/`, dan menjalankan PHP server dengan document root `/app/public`.
- `app.yaml` — Konfigurasi Wasmer Edge (`kind: wasmer.io/App.v0`, environment produksi, dan `instaboot`).
- `.env.production.example` — Template environment variabel produksi.
- `build-wasmer.sh` — Skrip build produksi (`composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan view:cache`).

> **Catatan `.gitignore`:** Secara default Laravel memasukkan `/public/build` dan `/vendor` ke `.gitignore`. Pastikan saat menjalankan `wasmer deploy`, folder `public/build` dan `vendor` ikut terkemas (atau hapus sementara baris `/public/build` dari `.gitignore` bila deploy menggunakan CLI lokal).

---

## 3. Langkah-Langkah Deploy

### Langkah 1: Buat Database MySQL Eksternal
1. Daftar di penyedia MySQL (mis. **TiDB Cloud Serverless** di `tidbcloud.com`).
2. Buat cluster gratis, lalu buat database bernama `alterego`.
3. Catat nilai koneksi: `DB_HOST`, `DB_PORT` (biasanya `4000` atau `3306`), `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

### Langkah 2: Build Aset Produksi Secara Lokal
Jalankan perintah berikut di terminal dari dalam folder proyek `AlterEgo`:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan view:cache
```

Pastikan file musik `public/audio/what-if-i-call.mp3` sudah berada di tempatnya dan folder `public/build/manifest.json` terbentuk.

### Langkah 3: Jalankan Migrasi & Seeder ke Database Produksi
Dari komputer lokal Anda, arahkan sementara `.env` ke kredensial MySQL produksi (atau ekspor variabel env DB produksi), lalu jalankan:

```bash
php artisan migrate --force
php artisan db:seed --force
```

> Setelah selesai, kembalikan `.env` lokal Anda ke konfigurasi lokal agar tidak menimpa data produksi saat pengembangan.

### Langkah 4: Login ke Wasmer CLI
Pastikan `wasmer` CLI sudah terinstal (`wasmer --version`), lalu login:

```bash
wasmer login
```
Ikuti tautan otorisasi di browser sampai CLI terhubung dengan akun Wasmer Anda.

### Langkah 5: Uji Coba Lokal dengan Wasmer
Jalankan paket secara lokal menggunakan runtime WebAssembly PHP yang sama dengan Wasmer Edge:

```bash
wasmer run .
```
Buka `http://localhost:8080` di browser untuk memastikan server PHP WASI berjalan normal.

### Langkah 6: Generate `APP_KEY` & Simpan Secrets di Wasmer Edge
Generate kunci aplikasi baru khusus produksi:

```bash
php artisan key:generate --show
```
Salin output `base64:...` tersebut, lalu buat secrets di aplikasi Wasmer Anda:

```bash
wasmer app secrets create APP_KEY "base64:ISI_KEY_ANDA_DI_SINI"
wasmer app secrets create APP_URL "https://alterego.wasmer.app"
wasmer app secrets create DB_CONNECTION "mysql"
wasmer app secrets create DB_HOST "HOST_MYSQL_ANDA"
wasmer app secrets create DB_PORT "4000"
wasmer app secrets create DB_DATABASE "alterego"
wasmer app secrets create DB_USERNAME "USER_MYSQL_ANDA"
wasmer app secrets create DB_PASSWORD "PASSWORD_MYSQL_ANDA"
```

*(Opsional: jika Anda punya file `.env.production` yang sudah lengkap, Anda juga bisa mengunggah massal dengan `wasmer app secrets create --from-file=.env.production`.)*

### Langkah 7: Deploy ke Wasmer Edge
Jalankan perintah deploy dari root proyek:

```bash
wasmer deploy
```
Jika diminta memilih namespace/owner, pilih akun Wasmer Anda dan konfirmasi nama app `alterego`. Setelah selesai, Wasmer akan menampilkan URL live berakhiran **`https://alterego.wasmer.app`** (atau `https://<nama-app>-<namespace>.wasmer.app`).

---

## 4. Verifikasi Pasca-Deploy

1. Buka URL `*.wasmer.app` di browser.
2. Klik **"Masuk ke AlterEgo"** pada layar pembuka — pastikan audio `"What If I Call"` berputar mulus dan tidak terputus saat berpindah ke halaman **Kursus** atau **Leaderboard**.
3. Uji toggle tema **Gelap/Terang** serta tombol bahasa **ID / EN**.
4. Login dengan akun demo (`admin@alterego.test` / `guru1@alterego.test` / `siswa1@alterego.test`) untuk memastikan koneksi MySQL, session, dan otorisasi berjalan sempurna.
5. **Keamanan:** Segera ganti password akun Admin demo setelah verifikasi selesai di lingkungan produksi.
