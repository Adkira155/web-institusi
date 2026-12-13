# Konteks Proyek

Website profil institusi (kampus/sekolah) Indonesia. Backend Laravel, view Blade, Tailwind CSS, Alpine.js, database MySQL.
Acuan desain: design/DESIGN.md

# Aturan Wajib

1. Gunakan bahasa Indonesia untuk seluruh teks antarmuka dan komentar.
2. Ikuti konvensi Laravel: migration, model Eloquent, form request validation, resource controller, policy/permission.
3. Jangan menghapus fitur login/autentikasi yang sudah ada.
4. Jangan mengubah isi berkas .env dan jangan menulis kredensial ke kode.
5. Setiap fitur baru harus disertai seeder data contoh agar halaman tidak kosong.
6. Semua form wajib validasi server-side dan proteksi CSRF.
7. Upload gambar disimpan di storage publik (php artisan storage:link), validasi tipe dan ukuran.
8. Setelah selesai tiap tahap, jalankan: php artisan migrate:fresh --seed dan php artisan route:list, lalu laporkan hasilnya.
9. Kerjakan per tahap sesuai instruksi; jangan mengerjakan tahap berikutnya sebelum diminta.
10. Hindari raw SQL dan fungsi khusus MySQL agar kode mudah dipindah ke PostgreSQL.
11. Jangan memasang paket tambahan di luar yang diminta (misalnya Laravel Boost) kecuali diminta.
