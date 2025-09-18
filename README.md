# Proyek E-Voting Kampus

Ini adalah proyek aplikasi web e-voting yang dibangun untuk keperluan pemilihan di lingkungan kampus, seperti pemilihan BEM, Ketua Himpunan, dan lain-lain. Aplikasi ini dibangun dengan framework Laravel.

---

## 🚀 Teknologi yang Digunakan (Tech Stack)

* **Backend:** Laravel 12
* **Frontend:** Blade Engine & Tailwind CSS
* **Database:** MySQL
* **Server Lokal:** Laragon
* **Asset Bundling:** Vite

---

## ✅ Fitur Selesai (Admin MVP)

Saat ini, seluruh fungsionalitas backend untuk **Admin** sesuai rencana MVP sudah selesai dibangun. Admin dapat melakukan:

* **Modul Autentikasi**
    * Halaman Login yang aman.
    * Proses Login dan Logout.
    * Proteksi halaman admin (Middleware `auth`), hanya yang sudah login bisa masuk.

* **Modul Manajemen Pemilihan**
    * Melihat daftar semua sesi pemilihan.
    * Menambah sesi pemilihan baru (CRUD - Create).
    * Mengedit data sesi pemilihan (CRUD - Update).
    * Menghapus sesi pemilihan (CRUD - Delete).

* **Modul Manajemen Jabatan**
    * Melihat daftar jabatan yang terkait dengan sebuah sesi pemilihan.
    * Menambah jabatan baru untuk sesi pemilihan tertentu (CRUD - Create).
    * Mengedit data jabatan (CRUD - Update).
    * Menghapus jabatan (CRUD - Delete).

* **Modul Manajemen Kandidat**
    * Melihat daftar kandidat untuk sebuah jabatan spesifik.
    * Menambah kandidat baru, **termasuk fungsionalitas upload foto** (CRUD - Create).
    * Mengedit data kandidat, termasuk mengganti foto (CRUD - Update).
    * Menghapus kandidat, termasuk menghapus file foto dari server (CRUD - Delete).

---

## ⚙️ Panduan Instalasi & Setup

Berikut adalah langkah-langkah untuk menjalankan proyek ini di lingkungan baru:

1.  **Clone Repository**
    ```bash
    git clone [URL_GITHUB_ANDA]
    cd [NAMA_FOLDER_PROYEK]
    ```

2.  **Install Dependencies PHP**
    ```bash
    composer install
    ```

3.  **Siapkan File Environment**
    Salin file `.env.example` menjadi file `.env`.
    ```bash
    copy .env.example .env
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Konfigurasi Database**
    Buka file `.env` dan sesuaikan pengaturan database Anda. Pastikan sudah membuat database kosong dengan nama yang sesuai.

6.  **Jalankan Migrasi Database**
    ```bash
    php artisan migrate
    ```

7.  **Buat Link Storage**
    Perintah ini wajib agar foto yang diupload bisa tampil.
    ```bash
    php artisan storage:link
    ```

8.  **Install Dependencies JavaScript & Jalankan Vite**
    Buka terminal baru dan jalankan dua perintah ini. Biarkan terminal kedua tetap berjalan.
    ```bash
    npm install
    npm run dev
    ```
    
---

## 🧠 Analisis Alur & Algoritma

Aplikasi ini berjalan dalam tiga fase utama:

* **Fase 1: Pra-Pemilihan (Admin Setup)**
    * Admin menyiapkan semua data melalui dashboard: membuat sesi pemilihan, mendefinisikan jabatan, dan mendaftarkan kandidat untuk setiap jabatan.

* **Fase 2: Masa Pemilihan (User Voting)**
    * Pemilih (mahasiswa) login dan memberikan suaranya melalui antarmuka yang akan dibangun selanjutnya.

* **Fase 3: Pasca-Pemilihan (Hasil)**
    * Sistem ditutup, dan admin dapat melihat serta mempublikasikan hasil pemilihan.