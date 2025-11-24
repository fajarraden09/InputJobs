# 👨‍💻 Test Laravel MSJ 2025 Batch 2

Proyek ini adalah hasil pengerjaan Tes Laravel untuk MSJ 2025 Batch 2, fokus pada implementasi sistem manajemen lowongan dan pendaftaran magang dengan pembagian peran (Role-Based Access Control).

## 🚀 Setup Project (Langkah Awal)

1.  **Clone Repository:**
    ```bash
    git clone [LINK_REPO_ANDA]
    cd [NAMA_FOLDER_ANDA]
    ```

2.  **Instalasi Dependensi:**
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    (Sesuaikan kredensial database di file `.env`)

4.  **Migrasi dan Seeding Data:**
    Untuk menyiapkan semua tabel (departments, vacancies, registrants) dan data awal (Departemen & Akun Admin):
    ```bash
    php artisan migrate
    php artisan db:seed --class=DepartmentSeeder
    php artisan db:seed --class=UserSeeder
    ```

5.  **Kompilasi Frontend (Login UI):**
    ```bash
    npm install
    npm run build
    ```

6.  **Buat Storage Link (Penting untuk CV Upload):**
    ```bash
    php artisan storage:link
    ```

7.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```
    Akses aplikasi melalui: `http://localhost:8000/`

## 🔑 Detail Akses Akun & Role

Sistem ini menerapkan dua peran utama sesuai instruksi: **Admin** dan **Guest** (Pelamar).

| Peran | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin1@test.com` | `password123` | CRUD Lowongan, Approval, Report. |
| **Admin** | `admin2@test.com` | `password123` | CRUD Lowongan, Approval, Report. |
| **Guest** | *Silakan Register Baru* | `password` | Melihat Lowongan, Membuat Pendaftaran Magang. |

### Halaman Utama Admin (Setelah Login)
Semua fitur Admin terlindungi di bawah prefix `/admin`.
* **CRUD Lowongan:** `/admin/vacancies`
* **Seleksi/Approval:** `/admin/approval`
* **Report & Grafik:** `/admin/report`

### DATABASE SILAHKAN DISALIN UNTUK BISA LOGIN SEBAGAI ADMIN SESUAI PETUNJUK LOGIN DIATAS
Database berada didalam folder ini dengan nama ( db_test.sgl )

## ✅ Fitur Utama yang Dikerjakan

Proyek ini telah menyelesaikan semua poin utama dan poin tambahan sesuai instruksi:

1.  **Sistem Login & Role:** Login terpisah untuk Admin dan Guest.
2.  **Database Migration:** Tabel Lowongan, Departemen, dan Pendaftar dibuat sesuai spesifikasi field.
3.  **CRUD Master Lowongan:** Admin memiliki akses penuh Create, Read, Update, Delete.
4.  **Form Pendaftaran Guest:** Pelamar dapat mengisi data lengkap dan mengunggah CV (format PDF).
5.  **Fitur Approval Admin:** Admin dapat Accept (A) atau Reject (R) pelamar.
6.  **Report & Grafik:** Menyajikan ringkasan jumlah pendaftar per departemen dan status pendaftar (Diterima/Ditolak).

---

Terima kasih atas waktu yang diluangkan untuk menilai kode ini.