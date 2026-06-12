# Grouping System

## 📖 Deskripsi Proyek
Grouping System adalah aplikasi berbasis web yang dikembangkan sebagai Capstone Project pada mata kuliah **Full-Stack Programming**. Aplikasi ini dirancang untuk memfasilitasi komunikasi dan pengelolaan kelompok antara dosen dan mahasiswa. Pengguna dapat membuat grup, mengelola anggota, mengatur event, serta melakukan diskusi melalui fitur chat realtime. Proyek ini dibangun tanpa menggunakan framework PHP maupun framework CSS, sehingga seluruh logika aplikasi dikembangkan menggunakan PHP native dan jQuery sesuai dengan ketentuan proyek.

---

### ✨ Apa yang dapat dilakukan aplikasi ini?

#### Admin
- Mengelola data dosen (CRUD).
- Mengelola data mahasiswa (CRUD).
- Mengelola akun pengguna.
- Upload foto dosen dan mahasiswa.
- Paging pada halaman daftar data.

#### Dosen
- Login ke sistem.
- Mengubah password.
- Membuat grup baru.
- Keluar dari grup.
- Mengelola grup yang dibuat.
- Mengubah detail grup.
- Mengelola anggota grup.
- Mengelola event dalam grup.
- Membuat thread diskusi.
- Melakukan chat realtime menggunakan AJAX.

#### Mahasiswa
- Login ke sistem.
- Mengubah password.
- Bergabung ke grup menggunakan kode pendaftaran.
- Melihat detail grup.
- Keluar dari grup.
- Melihat anggota grup.
- Membuat thread diskusi.
- Melakukan chat realtime menggunakan AJAX.

---

## 🎯 Pencapaian Kompetensi Teknis
Aplikasi ini diimplementasikan dengan memenuhi kriteria Capstone Project berikut:
- **OOP PHP (Class):** Seluruh logika *Data Manipulation* (CRUD) dibungkus menggunakan *Class* PHP.
- **AJAX Pull-Message Chat:** Obrolan *real-time* dibangun murni dengan jQuery AJAX dan `setInterval()`, lengkap dengan penanda warna gelembung obrolan dan *timestamp*.
- **Responsive Web Design (RWD):** Antarmuka responsif penuh yang dibangun dari nol tanpa *framework* CSS.
- **Native Theming:** Mendukung mode Gelap dan Terang (Dark/Light mode) yang beradaptasi secara otomatis mengikuti preferensi tema pada sistem operasi (*Operating System*) pengguna.

---

## 🛠️ Tech Stack yang Digunakan

<div align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/jQuery-0769AD?style=flat&logo=jquery&logoColor=white" alt="jQuery" />
  <img src="https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white" alt="MySQL" />
</div>

---

## 📂 Struktur Direktori

```text
📦 grouping-system
 ┣ 📂 assets          # Berkas statis pendukung (jQuery, default profile, default logo)
 ┣ 📂 class           # Berkas OOP PHP (Models) untuk query database
 ┣ 📂 config          # Berkas konfigurasi sistem untuk koneksi database
 ┣ 📂 controllers     # Berkas pemroses logika backend yang dipisah per modul
 ┃ ┣ 📂 admin
 ┃ ┣ 📂 auth
 ┃ ┣ 📂 chat
 ┃ ┣ 📂 dashboard
 ┃ ┗ 📂 grup
 ┣ 📂 database        # Direktori penyimpanan file export SQL
 ┣ 📂 upload          # Direktori penyimpanan foto pengguna
 ┣ 📂 views           # Berkas antarmuka HTML/PHP (UI) yang dipisah per modul
 ┃ ┣ 📂 admin
 ┃ ┣ 📂 auth
 ┃ ┣ 📂 chat
 ┃ ┣ 📂 dashboard
 ┃ ┗ 📂 grup
 ┣ 📜 .gitignore      # Aturan pengecualian berkas untuk Git
 ┣ 📜 index.php       # Titik masuk utama aplikasi (Entry Point / Redirector)
 ┗ 📜 README.md       # Dokumentasi proyek
```

---

## 🚀 Instalasi & Konfigurasi

Untuk menjalankan proyek ini secara lokal di komputer Anda:

1. Pastikan Anda memiliki *Web Server* lokal terinstal (XAMPP/Laragon) dengan dukungan PHP dan MySQL.
2. Lakukan *Clone* repositori ini ke dalam *document root* Anda (`htdocs` atau `www`).
   ```bash
   git clone https://github.com/louisjcitra/grouping-system.git
   ```
3. Buka phpMyAdmin, buat *database* baru dengan nama `fullstack`.
4. *Import* file `fullstack.sql` (yang berada di dalam folder `database`) ke dalam *database* tersebut.
5. Konfigurasikan koneksi di dalam file **`config/data.php`**:
   ```php
   <?php
   define("SERVER_NAME", "localhost");
   define("DB_NAME", "fullstack"); // Nama database yang sudah dibuat
   define("USER_NAME", "root"); // Sesuaikan dengan username MySQL Anda
   define("PASSWORD", ""); // Sesuaikan dengan password MySQL Anda
   ?>
   ```
6. Akses aplikasi melalui *browser* di `http://localhost/grouping-system`.

---

## 🔐 Kredensial Pengujian (Akun Dummy)

Untuk memudahkan proses penilaian dan pengujian fitur aplikasi, silakan gunakan kredensial berikut:

* **Role Admin**
  * Username: `admin` 
  * Password: `password`
* **Role Dosen**
  * Username: `pep` 
  * Password: `pep`
* **Role Mahasiswa**
  * Username: `mitoma` 
  * Password: `mitoma`