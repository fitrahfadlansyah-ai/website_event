# Game Expo — Manajemen Event & Tiket QR

Aplikasi web manajemen event game menggunakan **Laravel 13**, **MySQL**, **Blade**, **Tailwind CSS**, **Resend**, dan **html5-qrcode**. Mendukung banyak event, satu game per event, satu tiket QR unik per tamu, import CSV, email tiket antrean, serta check-in melalui kamera HP.

## Fitur

- Login khusus **Admin** dan **Petugas**; registrasi publik dinonaktifkan.
- Admin membuat event, mengatur game/jadwal/lokasi/status/kapasitas, deadline pendaftaran, dan mengelola tamu.
- Akun petugas dibuat oleh Admin dari halaman **Petugas** dan dapat dinonaktifkan.
- Tamu dapat ditambah manual atau diimport dari CSV.
- Setiap tamu otomatis memperoleh satu tiket QR unik.
- Tiket tersedia sebagai halaman web, QR PNG, dan attachment email.
- Email dapat dikirim ulang per tiket atau massal per event.
- Import CSV memvalidasi setiap baris dan menyediakan laporan error CSV yang dapat diunduh.
- Check-in melalui kamera HP atau input token manual; hanya event berstatus `published` yang menerima check-in.
- Tiket hanya dapat digunakan satu kali. Pemindaian kedua ditolak dan menampilkan waktu check-in.
- Admin dapat mencabut tiket dan membuka kembali check-in.
- Dashboard, statistik kehadiran, laporan per event yang dapat difilter, dan ekspor CSV aman dari formula spreadsheet.
- Status pengiriman email dilacak sebagai `queued`, `sent`, atau `failed` dan dapat dipantau Admin per event.
- Pembuatan tamu dan tiket bersifat atomik; command perbaikan tersedia untuk data tiket lama yang hilang.

## Persyaratan

- PHP 8.5 stable atau lebih baru.
- Composer 2.
- Node.js 20+ dan npm.
- MySQL 8+ untuk deployment; SQLite dapat dipakai untuk development/pengujian lokal.
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `xml`, `xmlwriter`, `gd`, `intl`, dan `curl`.

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL:

```sql
CREATE DATABASE game_event CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `.env`:

```dotenv
APP_NAME="Game Expo"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://event.example.com
APP_FORCE_HTTPS=true
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=game_event
DB_USERNAME=root
DB_PASSWORD=password

QUEUE_CONNECTION=database
DB_QUEUE_RETRY_AFTER=300
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
TRUSTED_PROXIES=10.0.0.1/32
```

Jalankan migrasi, seed game, lalu buat admin pertama:

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan admin:create
```

`admin:create` sebaiknya dijalankan secara interaktif agar password tidak tersimpan pada riwayat shell. Versi non-interaktif juga tersedia untuk automation:

```bash
php artisan admin:create \
  --name="Admin Event" \
  --email="admin@example.com" \
  --password="password-minimal-8-karakter"
```

Opsi `--password` dapat masuk ke riwayat shell/process list; gunakan prompt interaktif atau secret manager pada environment produksi.

Seeder hanya memasukkan empat game awal: **Valorant**, **Mobile Legends**, **PUBG**, dan **CS2**. Seeder sengaja tidak membuat akun admin dengan password default.

## Menjalankan Aplikasi

Terminal development:

```bash
composer run dev
```

Perintah tersebut menjalankan server Laravel, queue worker, log viewer, dan Vite. Pada terminal terpisah, build frontend produksi:

```bash
npm run build
```

Queue email wajib aktif agar email tiket diproses:

```bash
php artisan queue:work --queue=emails,default --tries=3 --timeout=120
```

Untuk production, jalankan `queue:work` melalui Supervisor, systemd, atau layanan queue platform Anda. Nilai `DB_QUEUE_RETRY_AFTER=300` harus lebih besar daripada timeout job (120 detik) agar job yang masih berjalan tidak diambil worker lain.

## Konfigurasi Resend

1. Buat domain pengirim di dashboard Resend.
2. Verifikasi DNS domain tersebut.
3. Buat API key Resend.
4. Isi konfigurasi berikut:

```dotenv
MAIL_MAILER=resend
MAIL_FROM_ADDRESS="tiket@example.com"
MAIL_FROM_NAME="${APP_NAME}"
RESEND_API_KEY=re_xxxxxxxxx
RESEND_ROUTES=false
```

5. Jalankan worker queue.

Pengiriman menggunakan transport `resend` bawaan Laravel yang kompatibel dengan `resend/resend-laravel`. Lampiran QR PNG dan isi HTML/text email ikut dikirim. Setiap delivery memakai `Resend-Idempotency-Key` yang stabil sehingga retry tidak menghasilkan email ganda. `RESEND_ROUTES=false` menonaktifkan webhook bawaan paket; aktifkan hanya bila aplikasi memang menangani webhook Resend.

Untuk development tanpa API key, gunakan:

```dotenv
MAIL_MAILER=log
```

Admin dapat membuka halaman **Status Email** dari detail event untuk melihat penerima, status antrean/pengiriman, jumlah percobaan, waktu, ID provider, dan error. Failed delivery dapat dikirim ulang dari halaman tersebut.

## Kamera dan HTTPS

Browser hanya mengizinkan `getUserMedia` pada **HTTPS** di luar `localhost`. Konfigurasi production wajib meliputi:

- `APP_URL=https://...`, `APP_DEBUG=false`, dan `APP_FORCE_HTTPS=true` agar request HTTP dialihkan permanen ke HTTPS.
- `SESSION_SECURE_COOKIE=true` agar cookie sesi hanya dikirim melalui HTTPS.
- `TRUSTED_PROXIES` diisi dengan IP/CIDR reverse proxy yang memang dipercaya, misalnya `10.0.0.1/32` atau `10.0.0.0/24`. Header forwarded dari IP lain diabaikan.
- Reverse proxy meneruskan `X-Forwarded-Proto: https` dan `X-Forwarded-Host`; sanitasi header tersebut di proxy.
- HSTS dikonfigurasi pada reverse proxy/load balancer dan domain memakai sertifikat TLS valid.
- Hindari `TRUSTED_PROXIES=*` kecuali platform hosting menjamin semua forwarded header disanitasi.

Scanner dapat menerima token mentah maupun URL tiket. QR yang dihasilkan berisi URL tiket web, sehingga QR dapat dipindai langsung oleh scanner aplikasi. Halaman tiket publik dan PNG QR memakai `Cache-Control: no-store`, `Referrer-Policy: no-referrer`, serta `noindex` agar URL bearer tidak diindeks atau disimpan cache bersama.

## Format Import CSV

Header wajib, urutan kolom bebas:

```csv
name,email,phone,gamer_tag
Budi Santoso,budi@example.com,08123456789,BudiFPS
Sari,Sari@example.com,,SariGG
```

- `name` wajib, maksimal 255 karakter.
- `email` wajib, valid, dan unik di dalam event.
- `phone` dan `gamer_tag` opsional.
- Maksimal file 5 MB.
- Baris duplikat di file atau email yang sudah terdaftar pada event akan masuk laporan error.
- Kapasitas event dan `registration_deadline` ditegakkan per baris; baris yang tidak dapat ditambahkan tetap masuk laporan error.
- Pembuatan tamu dan tiket untuk setiap baris berlangsung dalam satu transaksi database.
- Laporan error dapat diunduh dari halaman hasil import dan sudah diamankan dari formula injection spreadsheet.

## Hak Akses

| Kemampuan | Admin | Petugas |
|---|:---:|:---:|
| Dashboard, melihat event/tamu/tiket | ✓ | ✓ |
| Menambah dan mengubah tamu | ✓ | ✓ |
| Scan dan check-in tiket | ✓ | ✓ |
| Kirim ulang email satu tiket | ✓ | ✓ |
| Buat/edit/hapus event | ✓ | — |
| Import CSV dan email massal | ✓ | — |
| Cabut/aktifkan ulang tiket | ✓ | — |
| Laporan dan monitoring status email | ✓ | — |
| Kelola akun petugas | ✓ | — |

## Struktur Domain

- `users`: role `admin`/`petugas` dan status aktif.
- `games`: katalog game.
- `events`: event, game, jadwal, lokasi, status, dan kapasitas.
- `attendees`: data tamu per event.
- `tickets`: token unik, status `active`/`checked_in`/`revoked`, dan waktu check-in.
- `ticket_scans`: audit check-in, reopen, dan pencabutan.
- `email_deliveries`: status dan detail pengiriman email.
- `import_batches`: ringkasan import dan error per baris.

Check-in hanya diterima untuk event berstatus `published`; event `draft`, `completed`, atau `cancelled` ditolak. Jadwal `starts_at`/`ends_at` tidak membatasi check-in secara otomatis—operator dapat menggunakan status event untuk membuka atau menutup operasional check-in.

Pemeriksaan check-in dilakukan dalam database transaction dengan `lockForUpdate`, sehingga pemindaian ganda tetap aman ketika beberapa petugas memindai tiket yang sama secara bersamaan.

## Perbaikan Tiket Legacy

Transaksi baru menjamin setiap tamu selalu memperoleh tiket. Untuk data lama yang dibuat sebelum mekanisme tersebut, gunakan:

```bash
php artisan tickets:repair-missing --dry-run
php artisan tickets:repair-missing
```

Perintah membuat tiket `active` dengan token unik hanya untuk tamu yang belum memiliki tiket. Jalankan `--dry-run` terlebih dahulu dan backup database sebelum penulisan.

## Pengujian

Pengujian memakai SQLite in-memory dan array mailer agar tidak memerlukan MySQL/Resend:

```bash
composer test
vendor/bin/pint --test
npm run build
```

`composer test` membersihkan cache konfigurasi sebelum menjalankan suite agar environment pengujian selalu memakai `APP_ENV=testing`. Jika menjalankan `php artisan test` secara langsung, jalankan `php artisan optimize:clear` terlebih dahulu.

Pengujian mencakup role, akun nonaktif, normalisasi email, CRUD event, kapasitas/deadline, atomisitas tamu+tiket, import CSV dan laporan error, formula-safe CSV, email queue/idempotency/status, QR PNG, cache header tiket, trusted proxy/HTTPS, check-in pertama/duplikat/event salah/tiket dicabut, reopening oleh Admin, laporan terfilter, dan command perbaikan tiket.

## Deployment Checklist

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, dan `APP_FORCE_HTTPS=true`.
- `SESSION_SECURE_COOKIE=true`; `TRUSTED_PROXIES` hanya berisi proxy yang dipercaya.
- `RESEND_API_KEY` dan domain email terverifikasi; `RESEND_ROUTES=false` kecuali webhook digunakan.
- Queue worker selalu aktif, timeout 120 detik, dan `DB_QUEUE_RETRY_AFTER=300`; failure queue dipantau.
- Database dan backup terjadwal.
- `storage` dan `bootstrap/cache` writable oleh proses PHP.
- Asset frontend dibangun dengan `npm run build`.
- Migration dijalankan sebelum aplikasi menerima traffic.
- `php artisan route:list --except-vendor` dipakai untuk memastikan route internal yang tidak diperlukan tidak aktif.

## Perintah Umum

```bash
php artisan migrate:fresh --seed   # Development: reset + seed game
php artisan admin:create           # Buat admin
php artisan tickets:repair-missing --dry-run  # Audit tiket legacy yang hilang
php artisan tickets:repair-missing           # Buat tiket legacy yang hilang
php artisan queue:work --queue=emails,default --timeout=120
php artisan optimize:clear
php artisan test
vendor/bin/pint
npm run build
```
"# website_event" 
