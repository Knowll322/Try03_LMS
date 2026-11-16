# Try03 LMS

Learning Management System berbasis PHP dan MySQL untuk mengelola kursus, materi, tugas, kuis, dan diskusi.

> **Jenis proyek:** Praktikum / Tugas Kuliah

## Ringkasan

Try03 LMS adalah aplikasi Learning Management System sederhana yang saya bangun sebagai tugas praktikum. Aplikasi ini dipakai untuk mengelola kursus beserta materi, tugas, kuis, dan forum diskusi, serta memisahkan hak akses antara admin dan pengguna biasa. Seluruh data disimpan di MySQL dan status login dijaga melalui session PHP. Antarmuka dibuat dengan HTML dan CSS murni tanpa framework frontend.

## Fitur

- Login dan registrasi pengguna dengan verifikasi `password_verify` serta penyimpanan session (`login.php`, `register.php`).
- Pemisahan hak akses admin dan pengguna biasa; keduanya diarahkan ke dashboard yang berbeda (`config.php`, `admin_dashboard.php`, `user_dashboard.php`).
- Dashboard admin menampilkan ringkasan jumlah kursus, jumlah pengguna, dan jumlah materi (`admin_dashboard.php`).
- CRUD kursus oleh admin, termasuk penghapusan materi dan kuis yang menempel pada kursus tersebut (`courses.php`).
- Pengelolaan materi dengan unggah berkas ke folder `uploads/` serta halaman pratinjau materi (`materials.php`, `view_material.php`).
- Penetapan tugas dengan batas waktu, disertai daftar pengumpulan yang menandai keterlambatan dan tautan unduh berkas (`assignments.php`, `view_submissions.php`).
- Peserta dapat mengunggah tugas; berkas lama otomatis dihapus dan diganti saat pengumpulan ulang (`submit_assignment.php`).
- Kuis pilihan ganda disimpan sebagai JSON dan dinilai otomatis, dilengkapi forum diskusi per kursus (`quiz.php`, `take_quiz.php`, `discussion.php`).

## Teknologi

![PHP](https://img.shields.io/badge/PHP-777BB4%20warna?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-4479A1%20warna?style=for-the-badge&logo=mysql)
![HTML](https://img.shields.io/badge/HTML-E34F26%20warna?style=for-the-badge&logo=html5)
![CSS](https://img.shields.io/badge/CSS-1572B6%20warna?style=for-the-badge&logo=css3)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E%20warna?style=for-the-badge&logo=javascript)
![Session](https://img.shields.io/badge/Session-4F5D95%20warna?style=for-the-badge)

## Cara Menjalankan

Aplikasi ini berjalan di lingkungan XAMPP dengan PHP dan MySQL lokal.

1. Salin/duplikasi folder ke `C:\xampp\htdocs\Try03_LMS\`
2. Jalankan Apache + MySQL dari XAMPP Control Panel
3. Buka http://localhost/phpmyadmin, buat database dengan nama `lms_db`, lalu buat database secara manual sesuai tabel yang dipakai di kode. Berkas `database.sql` yang tersedia di repo berukuran 0 byte (kosong) sehingga tidak dapat diimport.
4. Sesuaikan kredensial di `config.php` (host, user, password, nama database)
5. Buka http://localhost/Try03_LMS/ di browser

Tabel yang dipakai di kode: `users`, `courses`, `materials`, `quizzes`, `assignments`, `submissions`, `discussions`.

## Struktur Proyek

```
Try03_LMS/
├── admin_dashboard.php
├── assignments.php
├── config.php
├── courses.php
├── database.sql
├── discussion.php
├── index.php
├── login.php
├── logout.php
├── materials.php
├── my_courses.php
├── profile.php
├── quiz.php
├── register.php
├── script.js
├── style.css
├── submit_assignment.php
├── take_quiz.php
├── user_dashboard.php
├── users.php
├── view_course.php
├── view_material.php
├── view_submissions.php
├── submissions/
└── uploads/
```

## Catatan

- Kredensial database ditulis langsung di `config.php` dengan user `root` dan password kosong (default XAMPP). Untuk deployment nyata, kredensial sebaiknya dipindahkan ke environment variable atau file konfigurasi di luar repo.
- Folder `uploads/` dan `submissions/` pada repo ini hanya berisi data contoh. Berkas unggahan asli milik mahasiswa perlu dihapus dari riwayat git sebelum repositori dipublikasikan.
- Deployment Vercel belum dikonfigurasi untuk mengeksekusi PHP; jalankan lokal via XAMPP.
- Penghapusan kursus di `courses.php` masih dilakukan lewat query `mysqli_query` tanpa prepared statement. Untuk penggunaan produksi, query penghapusan sebaiknya diubah ke prepared statement.

## Lisensi

MIT License — lihat [LICENSE](LICENSE)
