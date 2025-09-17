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

## ⚙️ Panduan Instalasi & Setup

Berikut adalah langkah-langkah untuk menjalankan proyek ini di lingkungan baru:

1.  **Clone Repository**
    ```bash
    git clone [URL_GITHUB_ANDA]
    cd evoting-kampus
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
    Buka file `.env` dan sesuaikan pengaturan database:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=evoting-kampus
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    *Pastikan Anda sudah membuat database `evoting-kampus` di Laragon/HeidiSQL.*

6.  **Jalankan Migrasi Database**
    Perintah ini akan membuat semua tabel yang dibutuhkan.
    ```bash
    php artisan migrate
    ```

7.  **Install Dependencies JavaScript**
    ```bash
    npm install
    ```

8.  **Jalankan Server Development**
    Buka **dua terminal**.
    * Di terminal pertama, jalankan Vite:
        ```bash
        npm run dev
        ```
    * Di terminal kedua, jalankan server PHP (opsional, karena Laragon sudah menanganinya):
        ```bash
        php artisan serve
        ```
    *Akses aplikasi melalui URL Laragon Anda: `http://evoting-kampus.test`*

---

## 🧠 Analisis Alur & Algoritma

Aplikasi ini berjalan dalam tiga fase utama:

### Fase 1: Pra-Pemilihan (Admin Setup)
-   Admin melakukan login ke dashboard khusus.
-   Admin membuat sesi pemilihan baru (misal: "Pemilihan BEM 2025") dan mengatur jadwalnya.
-   Admin menambahkan jabatan yang diperebutkan (misal: "Ketua BEM").
-   Admin mendaftarkan para kandidat untuk setiap jabatan.
-   Admin mengimpor data pemilih (mahasiswa) dari file Excel/CSV yang didapat dari akademik. Sistem secara otomatis membuat akun dan mengirim email aktivasi.

### Fase 2: Masa Pemilihan (User Voting)
-   Sistem secara otomatis membuka akses pemilihan sesuai jadwal.
-   Pemilih (mahasiswa) login menggunakan NIM dan password.
-   Sistem memberlakukan verifikasi dua langkah (2FA) via email untuk keamanan tambahan.
-   Pemilih melihat surat suara, lalu memberikan suaranya.
-   Sistem anti-curang di database (`unique key` pada `user_id` & `jabatan_id`) mencegah pemilih memberikan suara lebih dari satu kali untuk jabatan yang sama.

### Fase 3: Pasca-Pemilihan (Hasil)
-   Sistem secara otomatis menutup akses pemilihan saat jadwal berakhir.
-   Admin dapat melihat hasil rekapitulasi suara secara real-time di dashboard.
-   Hasil perhitungan suara dapat dipublikasikan untuk dilihat oleh semua pemilih.

---

## 🗃️ Struktur Database

Database terdiri dari 5 tabel inti:
1.  **`users`**: Menyimpan data pemilih dan admin.
2.  **`pemilihan`**: Menyimpan informasi tentang setiap acara pemilihan.
3.  **`jabatan`**: Menyimpan data posisi/jabatan yang diperebutkan.
4.  **`kandidat`**: Menyimpan data para kandidat.
5.  **`votes`**: Mencatat setiap suara yang masuk sebagai bukti transaksi.