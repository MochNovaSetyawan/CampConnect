# CampConnect

CampConnect adalah aplikasi pengelolaan dan pendaftaran acara berbasis Laravel, Filament, MySQL, dan Docker. Peserta dapat menemukan acara, mendaftar, memeriksa status, mengunggah bukti pembayaran, dan mengunduh tiket. Admin dapat mengelola acara, peserta, serta melakukan verifikasi pembayaran melalui panel Filament.

Seluruh runtime aplikasi berjalan di Docker pada WSL Ubuntu, sehingga tidak membutuhkan XAMPP.

## Teknologi

- PHP 8.4 dan Apache
- Laravel 13
- Filament 5
- MySQL 8.4
- Blade dan Tailwind CSS 4
- Vite 8
- Docker Compose

## Fitur utama

### Peserta

- Melihat daftar dan detail acara yang sudah dipublikasikan.
- Melihat gambar, jadwal, lokasi, biaya, kuota, dan batas pendaftaran.
- Mendaftar tanpa membuat akun.
- Mendapatkan kode pendaftaran unik.
- Memeriksa status menggunakan kode pendaftaran dan email.
- Memulihkan kode dengan email dan nomor telepon.
- Mengunggah bukti pembayaran.
- Mengunduh tiket PNG setelah pembayaran terverifikasi.
- Mendapatkan konfirmasi otomatis untuk acara gratis.

### Admin

- Login menggunakan username dan password.
- Dashboard statistik dan grafik tren pendaftaran.
- CRUD acara beserta unggah gambar sampul.
- Mengatur publikasi, jadwal, biaya, dan kuota acara.
- Melihat dan mengelola data peserta.
- Memeriksa bukti pembayaran.
- Memverifikasi atau menolak pembayaran dengan catatan admin.

## Arsitektur Docker

| Service | Fungsi | Port lokal |
| --- | --- | --- |
| `app` | Laravel, PHP, Apache, Composer, dan Node.js | `8091` |
| `db` | Database MySQL | `33072` |
| `phpmyadmin` | Antarmuka pengelolaan database | `8092` |

Data MySQL disimpan dalam Docker volume `seminar_db`, sehingga tetap tersedia ketika container dihentikan atau dibuat ulang.

## Persyaratan

Sebelum menjalankan project, pastikan komputer sudah memiliki:

- Windows 10 atau Windows 11.
- WSL 2 dengan distro Ubuntu.
- Docker Desktop.
- Integrasi Docker Desktop untuk distro WSL sudah aktif.
- Git.
- Port `8091`, `8092`, dan `33072` tidak sedang digunakan aplikasi lain.

Semua perintah berikut dijalankan melalui terminal Ubuntu WSL.

## Instalasi

### 1. Clone repository

Ganti alamat repository dengan URL GitHub CampConnect:

```bash
git clone https://github.com/USERNAME/seminar_app.git
cd seminar_app
```

### 2. Buat file environment

```bash
cp .env.example .env
```

File `.env.example` sudah menggunakan hostname database `db`, sesuai nama service pada Docker Compose.

### 3. Build dan jalankan container

Pastikan Docker Desktop sudah aktif, kemudian jalankan:

```bash
docker compose up -d --build
```

Periksa status container:

```bash
docker compose ps
```

Pastikan service `app`, `db`, dan `phpmyadmin` berstatus berjalan. Service database juga harus berstatus `healthy`.

### 4. Pasang dependensi PHP

```bash
docker compose exec app composer install
```

### 5. Buat application key

```bash
docker compose exec --user www-data app php artisan key:generate
```

### 6. Buat database dan data demo

```bash
docker compose exec --user www-data app php artisan migrate --seed
```

Seeder akan membuat akun admin, tiga acara contoh, peserta, dan data pembayaran untuk keperluan demonstrasi.

### 7. Hubungkan folder penyimpanan publik

```bash
docker compose exec --user www-data app php artisan storage:link
```

### 8. Pasang dan build aset frontend

```bash
docker compose exec app npm install
docker compose exec app npm run build
```

Setelah seluruh proses selesai, aplikasi siap digunakan.

## Alamat aplikasi

| Halaman | URL |
| --- | --- |
| Website peserta | [http://localhost:8091](http://localhost:8091) |
| Panel admin | [http://localhost:8091/admin](http://localhost:8091/admin) |
| Login admin | [http://localhost:8091/admin/login](http://localhost:8091/admin/login) |
| phpMyAdmin | [http://localhost:8092](http://localhost:8092) |

## Akun demo

### Admin CampConnect

```text
Username: admin
Password: admin123
```

### phpMyAdmin

```text
Server: db
Username: pemweb
Password: pemweb123
Database: db_seminar
```

Kredensial tersebut hanya ditujukan untuk lingkungan pengembangan lokal. Ganti semua password sebelum menggunakan aplikasi di server publik.

## Perintah yang sering digunakan

### Menjalankan container

```bash
docker compose up -d
```

### Menghentikan container

```bash
docker compose down
```

### Melihat status container

```bash
docker compose ps
```

### Melihat log aplikasi

```bash
docker compose logs -f app
```

Tekan `Ctrl+C` untuk berhenti mengikuti log.

### Membuka shell container aplikasi

```bash
docker compose exec app bash
```

### Menjalankan migration

```bash
docker compose exec --user www-data app php artisan migrate
```

### Membuat ulang database demo

Perintah berikut akan menghapus seluruh data database lokal lalu menjalankan seeder kembali:

```bash
docker compose exec --user www-data app php artisan migrate:fresh --seed
```

### Membangun ulang aset frontend

```bash
docker compose exec app npm run build
```

## Pengujian

Jalankan seluruh pengujian Laravel:

```bash
docker compose exec --user www-data app php artisan test
```

Periksa format kode PHP tanpa mengubah file:

```bash
docker compose exec --user www-data app ./vendor/bin/pint --test
```

Validasi build frontend:

```bash
docker compose exec app npm run build
```

## Alur penggunaan

1. Admin login ke panel CampConnect.
2. Admin membuat dan mempublikasikan acara.
3. Peserta membuka acara dan mengisi formulir pendaftaran.
4. Sistem membuat kode pendaftaran unik.
5. Untuk acara berbayar, peserta mengunggah bukti pembayaran.
6. Admin memverifikasi atau menolak pembayaran.
7. Peserta yang sudah dikonfirmasi dapat mengunduh tiket PNG.

Untuk acara gratis, pendaftaran dan pembayaran langsung dikonfirmasi otomatis.

## Konfigurasi email

Project menggunakan:

```dotenv
MAIL_MAILER=log
```

Email tidak dikirim ke Gmail secara nyata. Jika fitur email ditambahkan, isi email akan ditulis ke log Laravel selama konfigurasi tersebut masih digunakan.

## Troubleshooting

### Tampilan tidak memiliki CSS

Jalankan kembali:

```bash
docker compose exec app npm install
docker compose exec app npm run build
```

Kemudian lakukan hard refresh menggunakan `Ctrl+F5`.

### Application key belum tersedia

```bash
docker compose exec --user www-data app php artisan key:generate
```

### Aplikasi tidak dapat terhubung ke database

Periksa status service:

```bash
docker compose ps
```

Pastikan service `db` berstatus `healthy`. Jika belum, lihat log database:

```bash
docker compose logs db
```

### Gambar atau bukti pembayaran tidak tampil

```bash
docker compose exec --user www-data app php artisan storage:link
```

### Port sudah digunakan

Ubah sisi kiri pemetaan port pada `docker-compose.yml`. Contoh:

```yaml
ports:
  - "8093:80"
```

Setelah mengubah port, sesuaikan juga `APP_URL` pada `.env`.

### Reset seluruh database Docker

Peringatan: perintah berikut menghapus container sekaligus seluruh data pada volume MySQL:

```bash
docker compose down -v
docker compose up -d
docker compose exec --user www-data app php artisan migrate --seed
```

## Catatan keamanan

- Jangan commit file `.env`.
- Jangan menggunakan kredensial demo pada server publik.
- Jangan menampilkan password database dalam video atau screenshot publik.
- Commit `composer.lock` dan `package-lock.json` agar versi dependensi konsisten.
- Konfigurasi produksi sebaiknya menggunakan `APP_DEBUG=false` dan password yang kuat.

## Struktur konfigurasi penting

| File | Kegunaan |
| --- | --- |
| `docker-compose.yml` | Service aplikasi, database, phpMyAdmin, port, volume, dan network |
| `Dockerfile` | Image PHP, Apache, Composer, Node.js, dan extension aplikasi |
| `.env` | Konfigurasi lokal dan koneksi database |
| `vite.config.js` | Build CSS, JavaScript, Tailwind, font, dan tema Filament |
| `routes/web.php` | Route halaman peserta |
| `app/Providers/Filament/AdminPanelProvider.php` | Konfigurasi panel admin |

---

CampConnect dibuat sebagai project pembelajaran pengembangan web menggunakan Laravel, Filament, MySQL, Docker, dan WSL Ubuntu.
