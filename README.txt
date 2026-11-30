PANDUAN INSTALASI WEBSITE MUSHOLA AL BARKAH + PANEL ADMIN

KEBUTUHAN:
- Hosting/server yang mendukung PHP 8.0+ dan MySQL 5.7+/MariaDB.
- Ekstensi PHP PDO MySQL dan Fileinfo aktif.

LANGKAH INSTALASI:
1. Upload seluruh isi folder ini ke hosting (misalnya public_html).
2. Buat database MySQL melalui cPanel/phpMyAdmin.
3. Buka database.sql, sesuaikan nama database jika perlu, lalu impor melalui phpMyAdmin.
4. Edit config.php: DB_HOST, DB_NAME, DB_USER, DB_PASS sesuai data hosting.
5. Pastikan folder uploads dapat ditulis oleh PHP (umumnya permission 755 atau sesuai panduan hosting).
6. Buka https://domain-anda/setup_admin.php untuk membuat akun admin pertama.
   Username minimal 4 karakter, password minimal 10 karakter.
7. Setelah akun berhasil dibuat, HAPUS setup_admin.php dari hosting.
8. Login melalui https://domain-anda/admin/login.php

PENGELOLAAN:
- Dashboard: ubah judul, deskripsi, profil, jadwal salat, alamat, WhatsApp, email.
- Unggah gambar banner dan profil.
- Tambah, edit, hapus berita/kegiatan.
- Tambah dan hapus foto galeri.
- Perubahan langsung dibaca oleh website publik; pengunjung tidak perlu login.
- Logout tersedia di bagian atas dashboard.

KEAMANAN:
- Password disimpan menggunakan password_hash() dan diverifikasi dengan password_verify().
- Query database menggunakan PDO prepared statements.
- Form admin dilindungi token CSRF.
- Session ID diperbarui setelah login.
- Upload hanya menerima file gambar dengan MIME tervalidasi, maksimal 5 MB.
- Gunakan HTTPS pada hosting.
- Buat password admin yang kuat dan jangan membagikannya.
- Hapus setup_admin.php segera setelah membuat admin.
- Backup database dan folder uploads secara berkala.

CATATAN:
- Website ini memakai PHP + MySQL. File HTML statis lama tidak dapat menjalankan login/database sendiri.
- Jadwal salat pada contoh awal tetap berupa nilai yang dapat diedit admin, belum otomatis mengikuti lokasi.
- Pastikan nama database pada config.php sama dengan database yang Anda buat.
