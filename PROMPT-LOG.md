# PROMPT-LOG

**Nama:** Adinda Ridha Salsabila
**NIM:** C030325002
**Proyek:** Website Profil Institusi (Laravel + MySQL + OpenCode + 9Router)

> Cara memakai berkas ini: bagian bertanda **[ISI]** wajib kamu isi sendiri setelah menjalankan prompt (model yang dipakai, hasil nyata, kendala yang benar-benar terjadi). Bagian "Prompt (ringkas)" sudah ditulis dan boleh kamu sesuaikan dengan prompt yang kamu pakai. Hapus kotak petunjuk ini dan semua teks "Petunjuk" sebelum dikumpulkan.

## Ringkasan Tahap

| No  | Tahap                                        | Model               | Status  |
| --- | -------------------------------------------- | ------------------- | ------- |
| 1   | Setup 9Router dan OpenCode                   | DeepSeek Flash Free | Selesai |
| 2   | A. Audit proyek (Plan)                       | Hy4 flash Free      | Selesai |
| 3   | 0. Login Breeze                              | DeepSeek Flash Free | Selesai |
| 4   | A2. Database dan seeder                      | DeepSeek Flash Free | Selesai |
| 5   | B1. Layout, navbar, footer, hero             | DeepSeek Flash Free | Selesai |
| 6   | B2. Seksi beranda                            | DeepSeek Flash Free | Selesai |
| 7   | B3a. Berita dan pengumuman (publik)          | DeepSeek Flash Free | Selesai |
| 8   | B3b. Profil, program studi, fasilitas        | DeepSeek Flash Free | Selesai |
| 9   | B3c. Kontak, halaman error, perapian         | DeepSeek Flash Free | Selesai |
| 10  | C1. Paket, role, permission, seeder          | DeepSeek Flash Free | Selesai |
| 11  | C2. Layout admin, route, dashboard           | DeepSeek Flash Free | Selesai |
| 12  | C3. Manajemen pengguna dan feature test RBAC | DeepSeek Flash Free | Selesai |
| 13  | D1. CRUD Berita dan Pengumuman               |                     | Belum   |
| 14  | D2. CRUD modul lainnya                       |                     | Belum   |
| 15  | E. Pengujian dan perapian                    |                     | Belum   |
| 16  | Modul tambahan mandiri                       |                     | Belum   |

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

**Prompt (ringkas):** Membuat migration, model Eloquent, dan seeder untuk 10 tabel konten (site_settings, hero_slides, leader_messages, news, announcements, vision_missions, study_programs, facilities, testimonials, system_links). Data contoh berbahasa Indonesia yang realistis, gambar memakai placeholder SVG lokal, tanpa controller dan view, serta tanpa raw SQL atau fungsi khusus MySQL.

**Hasil:** Berhasil. Perintah `php artisan migrate:fresh --seed` berjalan tanpa error dan seluruh seeder berstatus DONE. Sepuluh tabel konten terbentuk dan terisi data contoh (hero, sambutan pimpinan, berita, pengumuman, visi-misi, program studi, fasilitas, testimoni, tautan sistem informasi), serta diverifikasi di phpMyAdmin.

**Kendala dan solusi:** Tidak ada kendala.

---

## 5. B1. Layout, navbar, footer, hero

**Model:** [ISI]

**Prompt (ringkas):** Membuat frontend publik bagian 1 mengikuti `design/DESIGN.md`: layout Blade utama dengan komponen terpisah (topbar, navbar sticky dengan hamburger menu Alpine.js, footer 4 kolom dengan tautan sistem informasi dari tabel `system_links`), HomeController, dan halaman beranda berisi hero slider otomatis dari tabel `hero_slides` (tombol next/prev, indikator, overlay gelap). Seluruh data dari database, warna utama dari satu variabel yang mudah diganti.

**Hasil:** Berhasil. `npm run build` selesai tanpa error. Beranda menampilkan topbar, navbar sticky, hero slider otomatis, dan footer 4 kolom. Footer memuat 5 tautan sistem informasi yang terbuka di tab baru. Menu hamburger berfungsi di lebar 375 px. Warna sesuai `DESIGN.md`.

**Kendala dan solusi:** Tidak ada kendala.

---

## 6. B2. Seksi beranda

**Model:** [ISI]

**Prompt (ringkas):** Melengkapi beranda dengan seksi di bawah hero, seluruhnya dari database dan memakai komponen Blade yang sudah ada: sambutan pimpinan (`leader_messages`), berita terbaru 3 sampai 6 kartu, pengumuman aktif yang belum berakhir, visi dan misi, program studi, fasilitas, dan testimoni. _(Petunjuk: sesuaikan dengan seksi yang benar-benar kamu minta di prompt B2.)_

**Hasil:** [ISI. Tulis apa yang kamu lihat, contoh: `npm run build` tanpa error atau tidak; seksi mana saja yang tampil dengan data seeder; tampilan di 375 px dan 1366 px; ada tidaknya teks Lorem ipsum; tautan "Lihat Semua Berita" dan "Selengkapnya" masih mengarah ke halaman yang belum ada atau tidak.]

**Kendala dan solusi:** [ISI. Tulis "Tidak ada kendala" bila memang tidak ada.]

---

## 7. B3a. Halaman Berita dan Pengumuman (publik)

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian B3a: `/berita` (daftar kartu, hanya status published dan tanggal terbit tidak di masa depan, paginasi, pencarian dengan `whereLike`), `/berita/{slug}` (judul, tanggal, penulis, gambar sampul, isi, berita terkait; draft atau slug tidak ada memberi 404), `/pengumuman` (aktif dan belum berakhir, paginasi), dan `/pengumuman/{slug}` (isi dan tautan lampiran). NewsController dan AnnouncementController terpisah, eager loading, breadcrumb, alt pada gambar, lazy loading, tanpa raw SQL.

**Hasil:** [ISI. Cek dan tulis: `route:list --path=berita` dan `--path=pengumuman`; pencarian kata yang ada dan yang tidak ada; `/berita/ngawur` memberi 404; berita draft tidak tampil; tampilan 375 px dan 1366 px; hasil `npm run build`.]

**Kendala dan solusi:** [ISI]

---

## 8. B3b. Halaman Profil, Program Studi, dan Fasilitas

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian B3b: `/profil` (sambutan lengkap, visi, misi, tujuan, ringkasan identitas dari `site_settings`), `/program-studi` (grid kartu, filter `?jenjang=`), `/program-studi/{slug}` (detail; slug tidak ada memberi 404), dan `/fasilitas` (galeri dengan modal Alpine.js). Controller terpisah, semua data dari database, responsif, semua tautan navbar dan beranda yang terkait harus berfungsi.

**Hasil:** [ISI. Cek dan tulis: filter jenjang berjalan; modal fasilitas terbuka dan tertutup; semua menu navbar terbuka tanpa error; `route:list` publik; `npm run build`.]

**Kendala dan solusi:** [ISI]

---

## 9. B3c. Kontak, halaman error, dan perapian

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian B3c: halaman `/kontak` dari `site_settings` (tanpa form pesan), halaman 404 dan 500 berbahasa Indonesia, penanda menu aktif di navbar, judul dan meta description per halaman, pemeriksaan teks statis atau Lorem ipsum, `{!! !!}`, alt gambar, N+1, dan warna hardcode.

**Hasil:** [ISI. Cek dan tulis: `/kontak` tampil; halaman 404 berbahasa Indonesia; menu aktif tertandai; hasil `npm run build`.]

**Kendala dan solusi:** [ISI. Bila kuota model gratis sempat habis (pesan `Free usage exceeded ... retrying in ...`), tulis di sini model apa yang kamu ganti dan bagaimana kamu melanjutkan, misalnya dengan `git status` dan sesi baru `/new`.]

---

## 10. C1. Paket, role, permission, dan seeder

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian C1. Memasang `spatie/laravel-permission` (publish migration, migrate; berhenti dan lapor bila versi belum mendukung Laravel 13). Sistem login Breeze dipertahankan dan tidak dipasang ulang. Menambah trait `HasRoles` pada User dan kolom `is_active`. Membuat role `super_admin`, `admin_konten`, `editor`, dan permission berpola `modul.aksi` (lihat, tambah, ubah, hapus, serta terbitkan untuk berita dan pengumuman) untuk semua modul. Membuat `RolePermissionSeeder` (idempotent, dipanggil dari `DatabaseSeeder`) dan akun contoh `superadmin@contoh.test`, `admin@contoh.test`, `editor@contoh.test`, serta peringatan ganti kata sandi di README. Menampilkan matriks role terhadap permission.

**Hasil:** [ISI. Cek dan tulis: `composer require` berhasil atau tidak; `php artisan migrate:fresh --seed` tanpa error; di `php artisan tinker`, `getAllPermissions()` milik editor tidak memuat `berita.hapus` dan `berita.terbitkan`; tempel ringkasan matriks role terhadap permission dari agen.]

**Kendala dan solusi:** [ISI. Contoh yang mungkin terjadi: versi Spatie belum cocok dengan Laravel 13; cache permission lama (solusi: `php artisan permission:cache-reset`).]

---

## 11. C2. Layout admin, proteksi route, dan dashboard

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian C2. Grup route `/admin` (nama `admin.*`) dengan middleware `auth` dan pengecekan role; user tanpa role atau `is_active = false` ditolak. Layout admin Blade/Tailwind dengan sidebar dan topbar (drawer Alpine.js di ponsel), item sidebar memakai `@can`. Dashboard berisi jumlah berita, pengumuman, prodi, fasilitas, dan 5 berita terbaru (editor hanya melihat miliknya). Halaman 403 berbahasa Indonesia. Route placeholder untuk setiap menu, dilindungi permission `modul.lihat`.

**Hasil:** [ISI. Isi tabel uji berikut dengan hasil nyata (Ya/Tidak dan catatan):]

| Login sebagai   | Yang diuji                                        | Hasil |
| --------------- | ------------------------------------------------- | ----- |
| Guest           | `/admin` dialihkan ke login                       | [ISI] |
| User tanpa role | Ditolak di `/admin`                               | [ISI] |
| editor          | Sidebar hanya Berita dan Pengumuman; pengguna 403 | [ISI] |
| admin_konten    | Menu konten ada; pengguna dan pengaturan 403      | [ISI] |
| super_admin     | Semua menu terbuka                                | [ISI] |

**Kendala dan solusi:** [ISI]

---

## 12. C3. Manajemen pengguna dan feature test RBAC

**Model:** [ISI]

**Prompt (ringkas):** Mengerjakan hanya bagian C3. Modul Pengguna khusus `super_admin` di `/admin/pengguna`: tabel dengan pencarian `whereLike` dan paginasi, tambah, ubah, hapus dengan konfirmasi, tetapkan role, aktif/nonaktif, memakai resource controller, FormRequest, dan Policy. Super admin tidak boleh menghapus atau menonaktifkan dirinya sendiri dan tidak boleh menghapus `super_admin` terakhir. Tanpa registrasi publik. Memeriksa pembatasan percobaan login bawaan Breeze (tidak diduplikasi). Menulis feature test: guest dan user tanpa role ditolak, user nonaktif tidak bisa masuk, editor 403 di pengguna, admin_konten 403 di pengguna dan pengaturan, super_admin bisa membuka semua menu, super_admin tidak bisa menghapus dirinya sendiri.

**Hasil:** [ISI. Tulis hasil `php artisan test` (jumlah test dan lulus atau gagal); hasil uji manual membuat user baru, menonaktifkannya, lalu mencoba login; apakah `/register` memang tidak ada.]

**Kendala dan solusi:** [ISI]

---

## 13. D1. CRUD Berita dan Pengumuman

**Model:** DeepSeek Flash Free (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D1: membuat CRUD admin untuk modul Berita dan Pengumuman memakai layout admin dan permission dari tahap C (resource controller di namespace Admin, FormRequest, tabel dengan pencarian, filter status, paginasi, konfirmasi hapus). Berita mendukung unggah gambar sampul (maks 2 MB, jpg/png/webp), slug unik otomatis, status draft/published; role `editor` hanya melihat/mengubah berita miliknya dan statusnya selalu draft. Pengumuman mendukung lampiran opsional (pdf/doc/docx, maks 5 MB) dan tanggal berakhir opsional, serta penghapusan berkas lama dari storage saat data dihapus.

**Hasil:** [ISI: tulis hasil pengujianmu untuk tambah, ubah, unggah gambar/lampiran, hapus, dan pembatasan akses role editor vs admin_konten vs super_admin.]

**Kendala dan solusi:** [ISI: misalnya riwayat commit awal sempat tercampur di folder induk `D:\latihan` dan ada commit bernama "D2" yang ternyata bagian Pengumuman dari D1; diselesaikan dengan `git subtree split` agar repo `web-institusi` berdiri sendiri dan bersih.]

---

## 14. D2a. CRUD Hero Slider, Fasilitas, dan Testimoni

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2a: membuat CRUD admin untuk modul Hero Slider, Fasilitas, dan Testimoni (resource controller di namespace Admin, FormRequest, Policy, view index/create/edit berbahasa Indonesia). Fitur khusus: ubah urutan (`sort_order`) dan toggle aktif/nonaktif (`is_active`) langsung dari tabel index, unggah gambar/foto ke storage publik maksimal 2 MB (jpg/jpeg/png/webp), serta menghapus berkas lama dari storage saat gambar diganti atau data dihapus.

**Hasil:** Perintah `php artisan migrate:fresh --seed` berjalan sukses dan `php artisan route:list --path=admin` menampilkan seluruh route resource beserta `toggle-active` dan `update-order` untuk `/admin/hero`, `/admin/fasilitas`, dan `/admin/testimoni`. [ISI: lengkapi dengan hasil uji di browser—tambah, ubah, toggle aktif/nonaktif, ubah urutan langsung dari tabel, hapus data beserta berkas di `storage/app/public`, perubahan tampil di halaman publik, serta uji akses role `editor` mendapat 403.]

**Kendala dan solusi:**

1. Kuota harian provider **OpenCode Free** habis (`Free usage exceeded, subscribe to Go`), sehingga seluruh model berawalan `oc/` terkena limit. Solusi: menghubungkan provider **Kiro AI** lewat OAuth di dashboard 9Router, menambahkan model `kr/claude-sonnet-4.5` ke `opencode.json`, lalu mengganti model aktif melalui perintah `/models`.
2. Saat proses Build berlangsung, muncul error `[429] CREDIT_CONSUMPTION_RATE_EXCEEDED (reset after 1m 4s)` karena batas kecepatan permintaan per menit dari Kiro AI. Solusi: menunggu ±1–2 menit hingga batas kecepatan reset, kemudian melanjutkan pembuatan sisa berkas D2a.
3. Penyesuaian rencana sebelum Build: pada mode Plan, agen awalnya membatasi kolom `origin` testimoni maksimal 20 karakter, foto 1 MB, serta belum menyertakan kontrol urutan dan status langsung di tabel index. Solusi: memberikan koreksi pada mode Plan (`origin` menjadi `max:100`, gambar/foto maks 2 MB, dan menambahkan route `PATCH` `toggle-active` serta `update-order`) sebelum menyetujui Build.

---

## 15. D2b. CRUD Program Studi, Tautan Sistem, dan Visi-Misi

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2b: membuat CRUD admin untuk modul Program Studi, Tautan Sistem Informasi, dan Visi-Misi (resource controller di namespace Admin, FormRequest, Policy, view index/create/edit berbahasa Indonesia). Program Studi memiliki slug unik otomatis dari nama dan jenjang (D3/D4/S1/S2/S3), unggah gambar maks 2 MB, toggle status, dan ubah urutan di tabel. Tautan Sistem memvalidasi format URL, toggle status, dan ubah urutan. Visi-Misi dikelompokkan berdasarkan tipe (`visi`, `misi`, `tujuan`) dengan ubah urutan langsung di tabel.

**Hasil:** `php artisan route:list --path=admin` menampilkan 69 route aktif termasuk seluruh route `prodi`, `tautansistem`, dan `visimisi`, serta `npm run build` selesai tanpa error. [ISI: tulis hasil pengujianmu di browser untuk tambah, ubah, toggle status, ubah urutan, hapus data beserta berkas gambar prodi, perubahan tampil di halaman publik `/program-studi`, `/profil`, dan footer, serta akses role `editor` ditolak 403.]

**Kendala dan solusi:** Berkas `prompts-baru/prompt-D2b.md` tidak ditemukan saat sesi dimulai sehingga agen membaca struktur migration, model, dan permission yang ada untuk menyusun rencana kerja. [ISI: tambah kendala lain jika muncul saat uji browser, atau tulis tidak ada kendala lainnya.]

---

## 16. D2c. Sambutan Pimpinan dan Pengaturan Situs

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap D2c: membuat form edit tunggal untuk modul Sambutan Pimpinan (`/admin/sambutan`, unggah foto maks 2 MB dengan hapus foto lama dan memastikan hanya satu data aktif) serta Pengaturan Situs (`/admin/pengaturan`, khusus `super_admin`, meliputi identitas institusi, logo maks 2 MB, kontak, media sosial, teks footer, serta pengaturan warna utama `primary_color` dan aksen `accent_color` yang langsung disuntikkan ke variabel CSS tema pada `layouts/public.blade.php`).

**Hasil:** Perintah `php artisan migrate:fresh --seed` berhasil, `php artisan route:list --path=admin` menampilkan 71 route termasuk `admin.sambutan.edit/update` dan `admin.pengaturan.edit/update`, `npm run build` selesai tanpa error, serta `php artisan test` lulus 54 test (289 assertion). [ISI: tulis hasil pengujianmu di browser—mengubah sambutan & foto pimpinan lalu cek tampil di beranda, login sebagai `super_admin` untuk mengubah logo dan warna tema lalu cek perubahan langsung di landing page, serta memastikan `admin_konten` dan `editor` ditolak 403 saat membuka `/admin/pengaturan`.]

**Kendala dan solusi:**

1. Sebelum Build pada mode Plan, rencana awal masih menggunakan nama route placeholder lama (`admin.sambutan.index` dan `admin.pengaturan.index`) dan belum menerapkan `primary_color` serta `accent_color` ke variabel CSS layout publik. Solusi: meminta agen menyesuaikan rute sidebar ke `.edit`, memastikan atribut mass assignment (`Fillable`) dan helper `logoUrl()`/`photoUrl()` memakai disk `public`, serta menyuntikkan variabel CSS `--color-primary` dan `--color-gold` di `layouts/public.blade.php` sebelum Build dijalankan.
2. [ISI: tambah kendala lain jika muncul saat uji browser, atau hapus poin 2 ini jika tidak ada kendala lainnya.]

---

## 17. E. Pengujian dan perapian

**Model:** Kiro Claude Sonnet 4.5 (melalui 9Router)

**Prompt (ringkas):** Mengerjakan hanya tahap E: mengunci isolasi database pengujian SQLite in-memory (`:memory:`) dengan `force="true"` di `phpunit.xml`, melengkapi feature test PHPUnit (halaman publik, login admin, pembatasan guest/user tanpa role/user nonaktif 403, serta matriks hak akses `editor`, `admin_konten`, dan `super_admin`), audit keamanan dasar (`Fillable`, validasi upload disk `public`, escaping Blade, CSRF), pengecekan eager loading, halaman error 403/404 berbahasa Indonesia, serta pembaruan `README.md`.

**Hasil:** Perintah `php artisan config:clear`, `php artisan test`, `php artisan route:list --path=admin`, `npm run build`, dan `php artisan migrate:fresh --seed` berjalan tanpa error. [ISI: tulis jumlah total test dan assertion yang lulus dari `php artisan test` (lihat di akhir output test), serta hasil verifikasi manual halaman error 404/403 dan pembacaan `README.md`.]

**Kendala dan solusi:**

1. Berkas `prompts-baru/prompt-E.md` tidak ditemukan sehingga agen menyusun rencana berdasarkan 6 poin persyaratan tahap E pada prompt.
2. Pada audit tahap E ditemukan bahwa modul Berita dan Pengumuman sebelumnya masih menyimpan unggahan ke disk default (`local`) serta view CRUD admin Pengumuman belum lengkap. Solusi: menyeragamkan penyimpanan dan URL berkas Berita dan Pengumuman ke disk `public`, melengkapi view `admin/announcements`, dan menyesuaikan pengujian dengan `Storage::fake('public')`.
3. Perilaku akses `/admin` untuk user tanpa role dan user nonaktif sebelumnya masih mengarahkan ke beranda/login; diubah di `EnsureUserCanAccessAdmin` agar mengembalikan status `403 Forbidden` sesuai ketentuan modul.

---

## 18. Modul tambahan mandiri

**Model:** [ISI: misalnya DeepSeek V4.1 Flash Free / Kiro Claude Sonnet 4.5 melalui 9Router]

**Prompt (ringkas):** Membuat modul tambahan mandiri berupa fitur **Agenda Kegiatan** (`agendas`) lengkap dari sisi admin maupun publik tanpa menyentuh kode yang sudah stabil. Mencakup migration, model Eloquent (`Fillable`, cast tanggal, `imageUrl()`), seeder data contoh agenda kampus, pengaturan hak akses RBAC (`agenda.lihat`, `agenda.tambah`, `agenda.ubah`, `agenda.hapus` untuk `super_admin` dan `admin_konten`, serta `AgendaPolicy`), CRUD admin `/admin/agenda` dengan unggah poster ke disk `public` (maks 2 MB), pencarian, filter status, toggle aktif/nonaktif langsung dari tabel, tampilan ringkasan agenda terdekat di beranda serta halaman `/agenda` dan `/agenda/{slug}`, ditambah feature test PHPUnit.

**Hasil:** Perintah `php artisan migrate:fresh --seed`, `php artisan route:list --path=agenda`, `php artisan config:clear`, `php artisan test`, dan `npm run build` berjalan sukses. [ISI: tulis jumlah total test dan assertion yang lulus dari `php artisan test`, serta hasil uji manual di browser—tambah/ubah/toggle/hapus agenda sebagai `admin_konten`, tampil di beranda dan `/agenda`, serta akses role `editor` ditolak 403.]

**Kendala dan solusi:** [ISI: tulis kendala yang dialami saat proses Plan/Build atau uji browser modul Agenda beserta solusinya, atau tulis tidak ada kendala jika berjalan lancar.]
