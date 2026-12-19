# Portal Mahasiswa (Pertemuan 11)

## Menjalankan
1. Nyalakan Apache + MySQL (XAMPP/Laragon), salin folder ini ke `htdocs` / `www`.
2. Import database: phpMyAdmin → Import → `database/student_portal.sql`
   (atau: `mysql -u root < database/student_portal.sql`).
3. Buka `http://localhost/pertemuan11/index.php`.

Koneksi di `config/Database.php` (host `localhost`, user `root`, password kosong).
Password semua mahasiswa contoh: `password123`.

## Yang ditambahkan
- `database/student_portal.sql` — tabel `program_studi` & `mahasiswa` + data contoh
- `assets/css/style.css`, `assets/js/app.js` — tampilan & interaksi
- `views/partials/` — head, navbar, footer, daftar error (dipakai bersama oleh semua view)
