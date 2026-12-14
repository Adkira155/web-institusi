# PROMPT-LOG

**Nama:** Adinda Ridha Salsabila
**NIM:** C030325002
**Proyek:** Website Profil Institusi — Institut Karya Bangsa (Laravel 13 + MySQL + OpenCode + 9Router)

## Ringkasan Tahap

| No  | Tahap                                        | Model                    | Status  |
| --- | -------------------------------------------- | ------------------------ | ------- |
| 1   | Setup 9Router dan OpenCode                   | DeepSeek Flash Free      | Selesai |
| 2   | A. Audit proyek (Plan)                       | Hy4 flash Free           | Selesai |
| 3   | 0. Login Breeze                              | DeepSeek Flash Free      | Selesai |
| 4   | A2. Database dan seeder                      | DeepSeek Flash Free      | Selesai |
| 5   | B1. Layout, navbar, footer, hero             | DeepSeek Flash Free      | Selesai |
| 6   | B2. Seksi beranda                            | DeepSeek Flash Free      | Selesai |
| 7   | B3a. Berita dan pengumuman (publik)          | DeepSeek Flash Free      | Selesai |
| 8   | B3b. Profil, program studi, fasilitas        | DeepSeek Flash Free      | Selesai |
| 9   | B3c. Kontak, halaman error, perapian         | DeepSeek Flash Free      | Selesai |
| 10  | C1. Paket, role, permission, seeder          | DeepSeek Flash Free      | Selesai |
| 11  | C2. Layout admin, route, dashboard           | DeepSeek Flash Free      | Selesai |
| 12  | C3. Manajemen pengguna dan feature test RBAC | DeepSeek Flash Free      | Selesai |
| 13  | D1. CRUD Berita dan Pengumuman               | DeepSeek Flash Free      | Selesai |
| 14  | D2a. CRUD Hero, Fasilitas, dan Testimoni     | Kiro Claude Sonnet 4.5   | Selesai |
| 15  | D2b. CRUD Prodi, Tautan Sistem, Visi-Misi    | Kiro Claude Sonnet 4.5   | Selesai |
| 16  | D2c. Sambutan Pimpinan dan Pengaturan Situs  | Kiro Claude Sonnet 4.5   | Selesai |
| 17  | E. Pengujian dan perapian                    | Kiro Claude Sonnet 4.5   | Selesai |
| 18  | Modul tambahan mandiri (Agenda Kegiatan)     | DeepSeek V4.1 Flash Free | Selesai |

---

## 1. Setup 9Router dan OpenCode

**Model:** DeepSeek Flash Free (melalui 9Router)

**Prompt (ringkas):** Menginstal 9Router, menghubungkan provider OpenCode Free, membuat API key lokal, dan menulis `opencode.json` untuk OpenCode.

**Hasil:** Berhasil. OpenCode menjawab "siap" lewat model 9Router dalam 3,2 detik.

**Kendala dan solusi:**

1. `ECONNREFUSED`: 9Router belum berjalan. Solusi: jalankan `9router` di terminal terpisah sebelum membuka OpenCode.
2. `Missing API key`: variabel lingkungan tidak terbaca di terminal editor. Solusi: tulis `apiKey` langsung di `opencode.json`, lalu masukkan `opencode.json` ke `.gitignore`.
3. Kolom Models di menu CLI Tools tidak bisa diisi. Solusi: konfigurasi manual lewat `opencode.json`.

---

## 2. A. Audit proyek (mode Plan)

**Model:** Hy4 flash Free

**Prompt (ringkas):** Memeriksa proyek tanpa mengubah berkas, melaporkan versi, route, model, view, serta status Tailwind dan Alpine, lalu menyusun rencana tahap A sampai E.

**Hasil:** Rencana 5 tahap tersusun. Tidak ada berkas yang diubah. Proyek memakai Laravel 13, PHP 8.3, dan PHPUnit.

**Kendala dan solusi:**

1. Dialog pertanyaan OpenCode macet. Solusi: tutup terminal, lalu jalankan `opencode -c`.
2. Agen meminta pemasangan Laravel Boost dari `AGENTS.md` lama. Solusi: mengganti seluruh isi `AGENTS.md` dengan aturan wajib dari modul.

---

## 3. 0. Login Breeze

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Memasang Laravel Breeze (stack Blade) untuk login, logout, dan reset password. Tanpa registrasi publik. Tailwind dan Alpine dipertahankan, `.env` tidak diubah.

**Hasil:** Berhasil. Halaman `/login` tampil rapi dengan Tailwind dan teks berbahasa Indonesia (Email, Kata Sandi, Ingat saya, Lupa kata sandi, Masuk). Tidak ada tautan Register di halaman login.

**Kendala dan solusi:**

1. Sebelum tahap ini, `php artisan route:list` hanya menampilkan 4 route dan tidak ada route `login`, sehingga login perlu dipasang. Solusi: menjalankan prompt Breeze di OpenCode mode Build.
2. Perintah `git commit` sebelum tahap ini menampilkan "nothing to commit, working tree clean". Ini bukan error: semua perubahan sebelumnya sudah ter-commit.
3. Git menampilkan peringatan `CRLF will be replaced by LF` pada `package.json`. Ini hanya peringatan perbedaan akhir baris antara Windows dan Git, bukan error, dan commit tetap berhasil.

---

## 4. A2. Database dan seeder

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Membuat migration, model Eloquent, dan seeder untuk 10 tabel konten (`site_settings`, `hero_slides`, `leader_messages`, `news`, `announcements`, `vision_missions`, `study_programs`, `facilities`, `testimonials`, `system_links`). Data contoh berbahasa Indonesia yang realistis, gambar memakai placeholder SVG lokal, tanpa controller dan view, serta tanpa raw SQL atau fungsi khusus MySQL.

**Hasil:** Berhasil. Perintah `php artisan migrate:fresh --seed` berjalan tanpa error dan seluruh seeder berstatus DONE. Sepuluh tabel konten terbentuk dan terisi data contoh (hero, sambutan pimpinan, berita, pengumuman, visi-misi, program studi, fasilitas, testimoni, tautan sistem informasi), serta diverifikasi di phpMyAdmin.

**Kendala dan solusi:** Tidak ada kendala.

---

## 5. B1. Layout, navbar, footer, hero

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Membuat frontend publik bagian 1 mengikuti `design/DESIGN.md`: layout Blade utama dengan komponen terpisah (topbar, navbar sticky dengan hamburger menu Alpine.js, footer 4 kolom dengan tautan sistem informasi dari tabel `system_links`), `HomeController`, dan halaman beranda berisi hero slider otomatis dari tabel `hero_slides` (tombol next/prev, indikator, overlay gelap). Seluruh data dari database, warna utama dari satu variabel yang mudah diganti.

**Hasil:** Berhasil. `npm run build` selesai tanpa error. Beranda menampilkan topbar, navbar sticky, hero slider otomatis, dan footer 4 kolom. Footer memuat 5 tautan sistem informasi yang terbuka di tab baru. Menu hamburger berfungsi di lebar 375 px. Warna sesuai `DESIGN.md`.

**Kendala dan solusi:** Tidak ada kendala.

---

## 6. B2. Seksi beranda

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Melengkapi beranda dengan seksi di bawah hero, seluruhnya dari database dan memakai komponen Blade yang sudah ada: sambutan pimpinan (`leader_messages`), berita terbaru, pengumuman aktif yang belum berakhir, visi dan misi, program studi, fasilitas, dan testimoni.

**Hasil:** Berhasil. `npm run build` selesai tanpa error. Seluruh seksi di bawah hero tampil rapi pada lebar layar 375 px maupun 1366 px menggunakan data hasil seeder tanpa teks Lorem ipsum.

**Kendala dan solusi:** Tidak ada kendala.

---

## 7. B3a. Halaman Berita dan Pengumuman (publik)

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian B3a: `/berita` (daftar kartu, hanya status published dan tanggal terbit tidak di masa depan, paginasi, pencarian dengan `whereLike`), `/berita/{slug}` (judul, tanggal, penulis, gambar sampul, isi, berita terkait; draft atau slug tidak ada memberi 404), `/pengumuman` (aktif dan belum berakhir, paginasi), dan `/pengumuman/{slug}` (isi dan tautan lampiran). `NewsController` dan `AnnouncementController` terpisah, eager loading, breadcrumb, alt pada gambar, lazy loading, tanpa raw SQL.

**Hasil:** Berhasil. `php artisan route:list --path=berita` dan `--path=pengumuman` terdaftar lengkap, `npm run build` tanpa error. Fitur pencarian dan paginasi berjalan normal, berita berstatus draft tidak tampil di publik, dan akses ke `/berita/ngawur` menghasilkan halaman 404. Tampilan responsif di 375 px dan 1366 px.

**Kendala dan solusi:** Tidak ada kendala.

---

## 8. B3b. Halaman Profil, Program Studi, dan Fasilitas

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian B3b: `/profil` (sambutan lengkap, visi, misi, tujuan, ringkasan identitas dari `site_settings`), `/program-studi` (grid kartu, filter `?jenjang=`), `/program-studi/{slug}` (detail; slug tidak ada memberi 404), dan `/fasilitas` (galeri dengan modal Alpine.js). Controller terpisah, semua data dari database, responsif, semua tautan navbar dan beranda yang terkait berfungsi.

**Hasil:** Berhasil. Seluruh menu navbar (`/profil`, `/program-studi`, `/fasilitas`) terbuka tanpa error, filter jenjang pada halaman program studi berfungsi, dan modal pratinjau galeri fasilitas dapat dibuka maupun ditutup dengan baik. `npm run build` selesai tanpa error.

**Kendala dan solusi:** Tidak ada kendala.

---

## 9. B3c. Kontak, halaman error, dan perapian

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian B3c: halaman `/kontak` dari `site_settings` (tanpa form pesan), halaman 404 dan 500 berbahasa Indonesia, penanda menu aktif di navbar, judul dan meta description per halaman, pemeriksaan teks statis atau Lorem ipsum, `{!! !!}`, alt gambar, N+1, dan warna hardcode.

**Hasil:** Berhasil. Halaman `/kontak` menampilkan informasi kontak, alamat, jam layanan, dan tautan media sosial dari `site_settings`. Penanda menu aktif di navbar bekerja sesuai halaman yang dibuka, halaman 404 tampil berbahasa Indonesia, dan `npm run build` berjalan tanpa error.

**Kendala dan solusi:** Tidak ada kendala.

---

## 10. C1. Paket, role, permission, dan seeder

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian C1. Memasang `spatie/laravel-permission` (publish migration, migrate). Sistem login Breeze dipertahankan dan tidak dipasang ulang. Menambah trait `HasRoles` pada `User` dan kolom `is_active`. Membuat role `super_admin`, `admin_konten`, `editor`, dan permission berpola `modul.aksi` (`lihat`, `tambah`, `ubah`, `hapus`, serta `terbitkan` untuk berita dan pengumuman) untuk semua modul. Membuat `RolePermissionSeeder` (idempotent, dipanggil dari `DatabaseSeeder`) dan akun contoh `superadmin@contoh.test`, `admin@contoh.test`, `editor@contoh.test`.

**Hasil:** Berhasil. `composer require spatie/laravel-permission` kompatibel dengan Laravel 13, `php artisan migrate:fresh --seed` berjalan tanpa error. Pengecekan melalui `php artisan tinker` memastikan `editor` tidak memiliki permission `berita.hapus` maupun `berita.terbitkan`, sedangkan `super_admin` memiliki seluruh permission.

**Kendala dan solusi:** Tidak ada kendala.

---

## 11. C2. Layout admin, proteksi route, dan dashboard

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian C2. Grup route `/admin` (nama `admin.*`) dengan middleware `auth` dan pengecekan role; user tanpa role atau `is_active = false` ditolak. Layout admin Blade/Tailwind dengan sidebar dan topbar (drawer Alpine.js di ponsel), item sidebar memakai `@can`. Dashboard berisi jumlah berita, pengumuman, prodi, fasilitas, dan 5 berita terbaru (editor hanya melihat miliknya). Halaman 403 berbahasa Indonesia. Route placeholder untuk setiap menu, dilindungi permission `modul.lihat`.

**Hasil:** Berhasil. Pengujian akses per role berjalan sesuai ketentuan:

| Login sebagai   | Yang diuji                                        | Hasil                                                              |
| --------------- | ------------------------------------------------- | ------------------------------------------------------------------ |
| Guest           | `/admin` dialihkan ke login                       | Ya, dialihkan ke `/login`                                          |
| User tanpa role | Ditolak di `/admin`                               | Ya, akses `/admin` ditolak                                         |
| editor          | Sidebar hanya Berita dan Pengumuman; pengguna 403 | Ya, menu lain tersembunyi dan akses langsung `/admin/pengguna` 403 |
| admin_konten    | Menu konten ada; pengguna dan pengaturan 403      | Ya, seluruh menu konten tampil; pengguna dan pengaturan 403        |
| super_admin     | Semua menu terbuka                                | Ya, seluruh menu dan dashboard terbuka                             |

**Kendala dan solusi:** Tidak ada kendala.

---

## 12. C3. Manajemen pengguna dan feature test RBAC

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Mengerjakan hanya bagian C3. Modul Pengguna khusus `super_admin` di `/admin/pengguna`: tabel dengan pencarian `whereLike` dan paginasi, tambah, ubah, hapus dengan konfirmasi, tetapkan role, aktif/nonaktif, memakai resource controller, FormRequest, dan Policy. Super admin tidak boleh menghapus atau menonaktifkan dirinya sendiri dan tidak boleh menghapus `super_admin` terakhir. Tanpa registrasi publik. Menulis feature test RBAC lengkap.

**Hasil:** Berhasil. `php artisan test` lulus seluruh feature test RBAC. Uji manual di browser memastikan `super_admin` dapat membuat user baru, menonaktifkannya (sehingga user tersebut gagal login), tombol hapus/nonaktif untuk akun sendiri dinonaktifkan, dan route `/register` tidak tersedia.

**Kendala dan solusi:** Tidak ada kendala.

---

## 13. D1. CRUD Berita dan Pengumuman

**Model:** DeepSeek Flash Free (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D1: membuat CRUD admin untuk modul Berita dan Pengumuman memakai layout admin dan permission dari tahap C (resource controller di namespace Admin, FormRequest, tabel dengan pencarian, filter status, paginasi, konfirmasi hapus). Berita mendukung unggah gambar sampul (maks 2 MB, jpg/png/webp), slug unik otomatis, status draft/published; role `editor` hanya melihat/mengubah berita miliknya dan statusnya selalu draft. Pengumuman mendukung lampiran opsional (pdf/doc/docx, maks 5 MB) dan tanggal berakhir opsional, serta penghapusan berkas lama dari storage saat data dihapus.

**Hasil:** Berhasil. CRUD Berita dan Pengumuman berjalan lancar: tambah, ubah, pencarian, filter status, unggah gambar sampul dan lampiran, serta penghapusan data beserta berkas lama dari storage. Pembatasan role `editor` (hanya melihat/mengubah berita miliknya dan status terkunci draft) berjalan sesuai kebijakan.

**Kendala dan solusi:** Riwayat commit awal sempat tercampur dengan folder induk `D:\latihan` dan terdapat commit bernama "D2" yang sebenarnya merupakan bagian Pengumuman dari D1. Solusi: memisahkan direktori menggunakan `git subtree split` agar repositori `D:\latihan\web-institusi` berdiri sendiri dengan riwayat commit yang bersih.

---

## 14. D2a. CRUD Hero Slider, Fasilitas, dan Testimoni

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2a: membuat CRUD admin untuk modul Hero Slider, Fasilitas, dan Testimoni (resource controller di namespace Admin, FormRequest, Policy, view index/create/edit berbahasa Indonesia). Fitur khusus: ubah urutan (`sort_order`) dan toggle aktif/nonaktif (`is_active`) langsung dari tabel index, unggah gambar/foto ke storage publik maksimal 2 MB (jpg/jpeg/png/webp), serta menghapus berkas lama dari storage saat gambar diganti atau data dihapus.

**Hasil:** Berhasil. Perintah `php artisan migrate:fresh --seed` berjalan sukses dan `php artisan route:list --path=admin` menampilkan seluruh route resource beserta `toggle-active` dan `update-order` untuk `/admin/hero`, `/admin/fasilitas`, dan `/admin/testimoni`. Pengujian di browser menunjukkan fitur tambah, ubah, toggle aktif/nonaktif, ubah urutan langsung dari tabel, dan hapus data beserta berkas di `storage/app/public` berjalan normal, perubahan langsung tampil di halaman publik, serta akses role `editor` mendapat 403.

**Kendala dan solusi:**

1. Kuota harian provider **OpenCode Free** habis (`Free usage exceeded, subscribe to Go`), sehingga seluruh model berawalan `oc/` terkena limit. Solusi: menghubungkan provider **Kiro AI** lewat OAuth di dashboard 9Router, menambahkan model `kr/claude-sonnet-4.5` ke `opencode.json`, lalu mengganti model aktif melalui perintah `/models`.
2. Saat proses Build berlangsung, muncul error `[429] CREDIT_CONSUMPTION_RATE_EXCEEDED (reset after 1m 4s)` karena batas kecepatan permintaan per menit dari Kiro AI. Solusi: menunggu ±1–2 menit hingga batas kecepatan reset, kemudian melanjutkan pembuatan sisa berkas D2a.
3. Penyesuaian rencana sebelum Build: pada mode Plan, agen awalnya membatasi kolom `origin` testimoni maksimal 20 karakter, foto 1 MB, serta belum menyertakan kontrol urutan dan status langsung di tabel index. Solusi: memberikan koreksi pada mode Plan (`origin` menjadi `max:100`, gambar/foto maks 2 MB, dan menambahkan route `PATCH` `toggle-active` serta `update-order`) sebelum menyetujui Build.

---

## 15. D2b. CRUD Program Studi, Tautan Sistem, dan Visi-Misi

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2b: membuat CRUD admin untuk modul Program Studi, Tautan Sistem Informasi, dan Visi-Misi (resource controller di namespace Admin, FormRequest, Policy, view index/create/edit berbahasa Indonesia). Program Studi memiliki slug unik otomatis dari nama dan jenjang (D3/D4/S1/S2/S3), unggah gambar maks 2 MB, toggle status, dan ubah urutan di tabel. Tautan Sistem memvalidasi format URL, toggle status, dan ubah urutan. Visi-Misi dikelompokkan berdasarkan tipe (`visi`, `misi`, `tujuan`) dengan ubah urutan langsung di tabel.

**Hasil:** Berhasil. `php artisan route:list --path=admin` menampilkan 69 route aktif termasuk seluruh route `prodi`, `tautansistem`, dan `visimisi`, serta `npm run build` selesai tanpa error. Pengujian di browser memastikan fitur tambah, ubah, toggle status, ubah urutan, dan hapus data beserta gambar prodi berfungsi baik, perubahan langsung muncul di `/program-studi`, `/profil`, dan footer, serta akses role `editor` ditolak 403.

**Kendala dan solusi:** Berkas `prompts-baru/prompt-D2b.md` tidak ditemukan saat sesi dimulai sehingga agen membaca struktur migration, model, dan permission yang ada untuk menyusun rencana kerja.

---

## 16. D2c. Sambutan Pimpinan dan Pengaturan Situs

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2c: membuat form edit tunggal untuk modul Sambutan Pimpinan (`/admin/sambutan`, unggah foto maks 2 MB dengan hapus foto lama dan memastikan hanya satu data aktif) serta Pengaturan Situs (`/admin/pengaturan`, khusus `super_admin`, meliputi identitas institusi, logo maks 2 MB, kontak, media sosial, teks footer, serta pengaturan warna utama `primary_color` dan aksen `accent_color` yang langsung disuntikkan ke variabel CSS tema pada `layouts/public.blade.php`).

**Hasil:** Berhasil. Perintah `php artisan migrate:fresh --seed` berhasil, `php artisan route:list --path=admin` menampilkan 71 route termasuk `admin.sambutan.edit/update` dan `admin.pengaturan.edit/update`, `npm run build` selesai tanpa error, serta `php artisan test` lulus 54 test (289 assertion). Uji di browser memastikan perubahan sambutan, logo, dan warna tema oleh `super_admin` langsung mengubah tampilan landing page, sedangkan `admin_konten` dan `editor` ditolak 403 saat mengakses `/admin/pengaturan`.

**Kendala dan solusi:** Sebelum Build pada mode Plan, rencana awal masih menggunakan nama route placeholder lama (`admin.sambutan.index` dan `admin.pengaturan.index`) dan belum menerapkan `primary_color` serta `accent_color` ke variabel CSS layout publik. Solusi: meminta agen menyesuaikan rute sidebar ke `.edit`, memastikan atribut mass assignment (`Fillable`) dan helper `logoUrl()`/`photoUrl()` memakai disk `public`, serta menyuntikkan variabel CSS `--color-primary` dan `--color-gold` di `layouts/public.blade.php` sebelum Build dijalankan.

---

## 17. E. Pengujian dan perapian

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap E: mengunci isolasi database pengujian SQLite in-memory (`:memory:`) dengan `force="true"` di `phpunit.xml`, melengkapi feature test PHPUnit (halaman publik, login admin, pembatasan guest/user tanpa role/user nonaktif 403, serta matriks hak akses `editor`, `admin_konten`, dan `super_admin`), audit keamanan dasar (`Fillable`, validasi upload disk `public`, escaping Blade, CSRF), pengecekan eager loading, halaman error 403/404 berbahasa Indonesia, serta pembaruan `README.md`.

**Hasil:** Berhasil. Perintah `php artisan config:clear`, `php artisan test`, `php artisan route:list --path=admin`, `npm run build`, dan `php artisan migrate:fresh --seed` berjalan tanpa error dengan 72 test lulus (398 assertion), serta `TestingEnvironmentTest` memastikan `pdo_sqlite` aktif dan database MySQL `web_institusi` tidak tersentuh saat pengujian. Halaman error 403/404 tampil berbahasa Indonesia dan `README.md` telah diperbarui lengkap.

**Kendala dan solusi:**

1. Berkas `prompts-baru/prompt-E.md` tidak ditemukan sehingga agen menyusun rencana berdasarkan 6 poin persyaratan tahap E pada prompt.
2. Pada audit tahap E ditemukan bahwa modul Berita dan Pengumuman sebelumnya masih menyimpan unggahan ke disk default (`local`) serta view CRUD admin Pengumuman belum lengkap. Solusi: menyeragamkan penyimpanan dan URL berkas Berita dan Pengumuman ke disk `public`, melengkapi view `admin/announcements`, dan menyesuaikan pengujian dengan `Storage::fake('public')`.
3. Perilaku akses `/admin` untuk user tanpa role dan user nonaktif sebelumnya masih mengarahkan ke beranda/login; diubah di `EnsureUserCanAccessAdmin` agar mengembalikan status `403 Forbidden` sesuai ketentuan modul.

---

## 18. Modul tambahan mandiri

**Model:** DeepSeek V4.1 Flash Free (melalui 9Router)

**Prompt (ringkas):** Membuat modul tambahan mandiri berupa fitur **Agenda Kegiatan** (`agendas`) lengkap dari sisi admin maupun publik tanpa menyentuh kode yang sudah stabil. Mencakup migration, model Eloquent (`Fillable`, cast tanggal, `imageUrl()`), seeder data contoh agenda kampus, pengaturan hak akses RBAC (`agenda.lihat`, `agenda.tambah`, `agenda.ubah`, `agenda.hapus` untuk `super_admin` dan `admin_konten`, serta `AgendaPolicy`), CRUD admin `/admin/agenda` dengan unggah poster ke disk `public` (maks 2 MB), pencarian, filter status, toggle aktif/nonaktif langsung dari tabel, tampilan ringkasan agenda terdekat di beranda serta halaman `/agenda` dan `/agenda/{slug}`, ditambah feature test PHPUnit.

**Hasil:** Berhasil. Perintah `php artisan migrate:fresh --seed`, `php artisan route:list --path=agenda`, `php artisan config:clear`, `php artisan test`, dan `npm run build` berjalan sukses seluruhnya. Pengujian di browser memastikan `super_admin` dan `admin_konten` dapat menambah, mengubah, mengaktifkan/menonaktifkan, dan menghapus agenda, agenda terdekat tampil di beranda maupun halaman `/agenda` dan `/agenda/{slug}`, sedangkan role `editor` mendapat status `403 Forbidden`.82 test lulus (490 assertion)

**Kendala dan solusi:** Sesi sempat mengalami compaction konteks saat penyusunan rencana awal sebelum Build; diatasi dengan mengonfirmasi dua asumsi perilaku agenda publik (hanya menampilkan agenda aktif yang belum berakhir dan gambar bersifat opsional dengan placeholder `agenda.svg`) sebelum menjalankan tahap Build.
