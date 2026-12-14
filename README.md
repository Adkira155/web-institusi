# Website Profil Institusi

Aplikasi profil institusi berbasis Laravel 13, Blade, Tailwind CSS, Alpine.js, dan MySQL. Halaman publik menampilkan beranda, profil, program studi, fasilitas, berita, pengumuman, dan kontak. Panel admin dilindungi autentikasi serta role `super_admin`, `admin_konten`, dan `editor`.

## Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL 8
- Ekstensi PHP `pdo_mysql`
- Ekstensi PHP `pdo_sqlite` untuk menjalankan pengujian

## Instalasi

```bash
composer install
```

Salin berkas contoh lingkungan:

```powershell
copy .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

## Konfigurasi `.env`

Sesuaikan nilai berikut pada `.env`:

```dotenv
APP_NAME="Website Profil Institusi"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_institusi
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

Buat database MySQL `web_institusi`, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Untuk mengulang seluruh data dari awal:

```bash
php artisan migrate:fresh --seed
```

Perintah `migrate:fresh` akan menghapus seluruh tabel dan data pada database yang aktif. Jangan jalankan perintah ini di produksi.

Buat tautan penyimpanan publik agar gambar dan lampiran dapat diakses:

```bash
php artisan storage:link
```

Pasang dependensi frontend dan bangun aset:

```bash
npm install
npm run build
```

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Di terminal terpisah, untuk mode pengembangan aset:

```bash
npm run dev
```

Alternatif, jalankan seluruh proses pengembangan sekaligus:

```bash
composer run dev
```

Buka `http://localhost:8000`. Halaman login admin berada di `http://localhost:8000/login`.

## Akun Contoh

Akun berikut dibuat oleh `DatabaseSeeder` dan `RolePermissionSeeder`:

| Role | Email | Kata sandi awal | Akses |
| --- | --- | --- | --- |
| `super_admin` | `superadmin@contoh.test` | `password` | Seluruh modul admin |
| `admin_konten` | `admin@contoh.test` | `password` | Konten, sambutan; tanpa pengguna dan pengaturan |
| `editor` | `editor@contoh.test` | `password` | Berita dan pengumuman miliknya, selalu draft |
| `super_admin` | `admin@ikb.ac.id` | `password` | Akun administrator lama |

> **Peringatan keamanan:** semua akun contoh memakai kata sandi awal `password`. Wajib mengganti kata sandi tersebut sebelum aplikasi dipakai di lingkungan produksi. Nonaktifkan atau hapus akun contoh yang tidak diperlukan.

## Pengujian

Pengujian memakai SQLite in-memory yang dikunci melalui `phpunit.xml`. Pastikan ekstensi `pdo_sqlite` aktif:

```bash
php -m | findstr pdo_sqlite
```

Bersihkan cache konfigurasi lalu jalankan pengujian:

```bash
php artisan config:clear
php artisan test
```

`php artisan test` menggunakan `DB_CONNECTION=sqlite` dan `DB_DATABASE=:memory:` sehingga tidak menyentuh database MySQL `web_institusi`.

Pemeriksaan route admin:

```bash
php artisan route:list --path=admin
```

Build aset produksi:

```bash
npm run build
```

## Catatan Produksi

- Atur `APP_ENV=production` dan `APP_DEBUG=false`.
- Ganti seluruh kata sandi akun contoh dan hapus akun yang tidak dipakai.
- Jalankan `php artisan storage:link` setelah deploy.
- Gunakan HTTPS dan lindungi berkas `.env`.
- Cadangkan database secara berkala sebelum menjalankan migrasi.
