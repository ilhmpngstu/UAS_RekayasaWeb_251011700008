# UAS Rekayasa Web - Company Profile & CMS (GIOI GROUP)

> Ujian Akhir Semester (UAS) Semester Ganjil T.A. 2026/2027  
> Program Studi Sistem Informasi S-1, Fakultas Ilmu Komputer  
> Universitas Pamulang (UNPAM)

---

## 👤 Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama Lengkap** | Ilham Pangestu |
| **NIM** | `251011700008` |
| **Digit Terakhir NIM** | **8** |
| **Kelas** | `03SIFE003` |
| **Mata Kuliah** | Rekayasa Web |
| **Dosen Pengampu** | Afif Efendi, M.Kom. |
| **Tema Proyek** | **Company Profile & Backend CMS (GIOI GROUP)** |
| **Nama Tabel** | `company_profiles`, `outlets`, `services`, `articles`, `galleries`, `users` |
| **Nama Database** | `database.sqlite` / `company_profile.sql` (MySQL dump) |
| **Nama Repositori** | `UAS_RekayasaWeb_251011700008` |

---

## 🛠️ Tech Stack & Alat Pengembang

- **Backend:** PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend:** Blade Templates, Tailwind CSS `^4.0`, Vite `^8.0`
- **PDF Export:** `barryvdh/laravel-dompdf` `^3.1`
- **Database:** SQLite (`database/database.sqlite`) & MySQL dump (`database/company_profile.sql`)
- **Testing:** PHPUnit `^12.5`

---

## ✨ Fitur Utama Aplikasi

### 1. Halaman Publik
- **Beranda** (`/`)
- **Tentang Kami** (`/about`)
- **Layanan** (`/services`)
- **Artikel & Detail Artikel** (`/articles`, `/articles/{slug}`)
- **Galeri** (`/gallery`)
- **Daftar & Detail Outlet** (`/outlets`, `/outlets/{slug}`)
- **Kontak** (`/contact`)

### 2. Autentikasi & Backend CMS (`/admin`)
- **Autentikasi Manual** (`/login`, `/logout`) berbasis Session & Password Hash dengan proteksi middleware `admin.auth`.
- **Dashboard Admin** (`/admin/dashboard`).
- **CRUD Manajemen Konten** (lengkap dengan upload gambar):
  - Profil Perusahaan (`/admin/company-profiles`)
  - Outlet (`/admin/outlets`)
  - Layanan (`/admin/services`)
  - Artikel (`/admin/articles`)
  - Galeri (`/admin/galleries`)
- **Laporan & Export PDF:** Halaman laporan outlet (`/admin/reports/outlets`) dan unduh PDF (`/admin/reports/outlets/pdf`).

---

## 🔐 Akun Demo Admin (Seeder)

| Field | Nilai |
| :--- | :--- |
| **URL Login** | `/login` |
| **Email** | `admin@gioigroup.com` |
| **Password** | `password123` |

---

## 🚀 Cara Menjalankan Proyek Secara Lokal

1. **Clone repositori**
   ```sh
   git clone https://github.com/ilhmpngstu/UAS_RekayasaWeb_251011700008.git
   cd UAS_RekayasaWeb_251011700008
   ```

2. **Install dependensi PHP & JavaScript**
   ```sh
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi environment**
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi & isi data awal (Seeder)**
   ```sh
   php artisan migrate --seed
   php artisan storage:link
   ```
   *(Opsional: jika menggunakan MySQL, sesuaikan konfigurasi `DB_*` di `.env` atau import `database/company_profile.sql`.)*

5. **Jalankan server pengembangan**
   ```sh
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`
