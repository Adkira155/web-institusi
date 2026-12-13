# PROMPT-LOG

**Nama:** Adinda Ridha Salsabila
**NIM:** C030325002
**Proyek:** Website Profil Institusi (Laravel + MySQL + OpenCode + 9Router)

## Ringkasan Tahap

| No  | Tahap                                 | Model               | Status  |
| --- | ------------------------------------- | ------------------- | ------- |
| 1   | Setup 9Router dan OpenCode            | DeepSeek Flash Free | Selesai |
| 2   | A. Audit proyek (Plan)                | Hy4 flash Free      | Selesai |
| 3   | 0. Login Breeze                       | DeepSeek Flash Free | Selesai |
| 4   | A2. Database dan seeder               | DeepSeek Flash Free | Selesai |
| 5   | B1. Layout, navbar, footer, hero      |                     | Selesai |
| 6   | B2. Seksi beranda                     |                     | Selesai |
| 7   | B3. Halaman berita, pengumuman, prodi |                     | Belum   |
| 8   | C. RBAC                               |                     | Belum   |
| 9   | D1. CRUD Berita dan Pengumuman        |                     | Belum   |
| 10  | D2. CRUD modul lainnya                |                     | Belum   |
| 11  | E. Pengujian dan perapian             |                     | Belum   |
| 12  | Modul tambahan mandiri                |                     | Belum   |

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

**Model:** DeepSeek Flash Free

**Prompt (ringkas):** Membuat frontend publik bagian 1 mengikuti `design/DESIGN.md`: layout Blade utama dengan komponen terpisah (topbar, navbar sticky dengan hamburger menu Alpine.js, footer 4 kolom dengan tautan sistem informasi dari tabel `system_links`), HomeController, dan halaman beranda berisi hero slider otomatis dari tabel `hero_slides` (tombol next/prev, indikator, overlay gelap). Seluruh data dari database, warna utama dari satu variabel yang mudah diganti.

**Hasil:** Berhasil. `npm run build` selesai tanpa error. Beranda menampilkan topbar, navbar sticky, hero slider otomatis, dan footer 4 kolom. Footer memuat 5 tautan sistem informasi yang terbuka di tab baru. Menu hamburger berfungsi di lebar 375 px. Warna sesuai `DESIGN.md`.

**Kendala dan solusi:** Tidak ada kendala.

---

## 6. B2. Seksi beranda

**Model:**

**Prompt (ringkas):**

**Hasil:**

**Kendala dan solusi:**
