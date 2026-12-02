# Sistem Absensi Mentoring FPK

Sistem Absensi Mentoring Forum Programmer Kaputama - Aplikasi manajemen kehadiran mentoring berbasis web dengan fitur QR Code dinamis dan approval pendaftaran anggota.

## Tentang Aplikasi

Sistem Absensi Mentoring FPK adalah aplikasi berbasis Laravel yang dirancang untuk mengelola kegiatan mentoring di Forum Programmer Kaputama, STMIK Kaputama. Aplikasi ini menyediakan fitur lengkap untuk admin, mentor, dan mentee dengan antarmuka modern yang mendukung dark mode dan light mode.

**Tagline:** #fromzerotohero

**Website:** forumprogrammerkaputama.my.id

## Fitur Utama

### Untuk Admin BPH FPK
- **Manajemen Pendaftaran Anggota**: Approve/reject pendaftaran anggota baru dengan notifikasi badge pending
- **Kelola Mentor**: Tambah, edit, reset password, dan hapus akun mentor
- **Kelola Anggota**: Manajemen lengkap data anggota dengan filter prodi, kelompok, dan status
- **CRUD Divisi Mentoring Dinamis**: Kelola divisi mentoring (Web Developer, Cyber Security, UI/UX, Data Science, dll)
- **Manajemen Kelompok**: Buat kelompok mentoring dan tentukan mentor penanggung jawab
- **Import Massal Anggota**: Upload file CSV untuk menambahkan anggota secara massal
- **Laporan & Export**: Rekap kehadiran dengan export CSV/Excel untuk LPJ

### Untuk Mentor
- **Kelola Kelompok**: Lihat dan kelola anggota dalam kelompok yang diampu
- **Buka Sesi Pertemuan**: Mulai sesi dengan pengaturan toleransi keterlambatan
- **QR Code Dinamis**: Generate QR Code yang auto-refresh setiap 20 detik dengan PIN cadangan 6 digit
- **Live Attendance**: Monitor daftar kehadiran secara real-time
- **Approval Izin**: Setujui/tolak pengajuan izin mentee
- **Tutup Sesi**: Tutup pertemuan dengan ringkasan materi dan upload foto dokumentasi

### Untuk Mentee
- **Gabung Kelompok**: Join kelompok menggunakan kode unik
- **Scan QR Code**: Absen menggunakan kamera HP dengan validasi token dinamis
- **Input PIN Manual**: Alternatif absensi dengan kode PIN 6 digit
- **Ajukan Izin Online**: Form pengajuan izin dengan alasan sebelum sesi ditutup
- **Riwayat Kehadiran**: Lihat statistik dan riwayat kehadiran pribadi
- **Materi Pertemuan**: Akses daftar materi setiap pertemuan

### Fitur Umum
- **Registrasi Mandiri**: Calon anggota dapat mendaftar sendiri dengan status pending
- **Dual Theme**: Dark mode dan light mode dengan preferensi tersimpan di localStorage
- **Profil User**: Edit foto profil, data akun, dan ubah password
- **Multi Kelompok**: Mentee dapat mengikuti lebih dari satu divisi mentoring
- **Releases**: Lihat riwayat versi dan unduh aset rilis terbaru dari GitHub
- **Responsive Design**: UI mobile-first dengan Tailwind CSS v4 dan Alpine.js
- **Lokalisasi Indonesia**: Semua pesan sistem dalam Bahasa Indonesia

## Teknologi yang Digunakan

- **Framework**: Laravel 13 (PHP 8.3)
- **Frontend**: Blade Template, Tailwind CSS v4, Alpine.js
- **Database**: MySQL / MariaDB
- **QR Code**: 
  - Server-side: `simplesoftwareio/simple-qrcode`
  - Client-side: `html5-qrcode` (scanner)
- **Tipografi**: Google Fonts - Plus Jakarta Sans

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- MySQL / MariaDB
- Node.js & NPM (untuk asset compilation)
- Web Server (Apache/Nginx) atau PHP Built-in Server

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/agungcrackz/fpk-mentoring.git
cd fpk-mentoring
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="FPK Mentoring"
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fpk_mentoring
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. Compile Assets

```bash
npm run build
```

Atau untuk development:

```bash
npm run dev
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses di: http://localhost:8000

## Akun Default (Seeder)

Setelah menjalankan seeder, gunakan akun berikut untuk login:

**Admin:**
- Username: `admin`
- Password: `password`

**Mentor & Mentee:**
- Login menggunakan NPM atau Email yang di-generate oleh seeder
- Password default: sesuai NPM (8 digit)

## Menjalankan di Jaringan Lokal (LAN/WiFi)

Untuk mengakses aplikasi dari HP dalam satu jaringan:

### 1. Cek IP Address Laptop

```bash
hostname -I
```

Contoh output: `192.168.0.107`

### 2. Update Environment

Edit `.env`:

```env
APP_URL=http://192.168.0.107:8000
```

### 3. Jalankan Server dengan Host 0.0.0.0

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Atau gunakan script yang disediakan:

```bash
./serve-lan.sh
```

### 4. Akses dari HP

Buka browser di HP dan akses: `http://192.168.0.107:8000`

**Catatan Penting:**
- Pastikan semua perangkat terhubung ke WiFi/LAN yang sama
- Untuk scan QR Code via kamera HP, browser memerlukan konteks aman (localhost atau HTTPS)
- Jika akses via IP tanpa HTTPS, gunakan opsi PIN 6 digit sebagai alternatif
- Untuk HTTPS di jaringan lokal, gunakan reverse proxy atau tunnel (ngrok/cloudflared)

## Import Anggota via CSV

### 1. Download Template CSV

Akses halaman kelompok dan klik tombol "Download Template CSV"

### 2. Isi Data Anggota

Format CSV:

```csv
npm,name,prodi,phone
12345678,Nama Lengkap,Teknik Informatika,081234567890
```

### 3. Upload File

Pilih file CSV dan klik "Import" untuk menambahkan anggota secara massal

## Struktur Database

**Users Table:**
- `role`: admin, mentor, mentee
- `status`: pending, approved, rejected
- Autentikasi menggunakan NPM atau Email

**Mentoring Programs:**
- Master divisi mentoring yang dapat dikelola secara dinamis

**Mentoring Groups:**
- Kelompok/kelas mentoring dengan kode join unik

**Mentoring Sessions:**
- Sesi pertemuan dengan QR Code dinamis dan PIN

**Attendances:**
- Status: hadir, terlambat, izin, alfa

## Development

### Menjalankan Test

```bash
composer test
```

### Format Code (Laravel Pint)

```bash
./vendor/bin/pint
```

### View Logs

```bash
php artisan pail
```

## Kontribusi

Kontribusi selalu terbuka! Silakan fork repository ini dan buat pull request untuk fitur atau perbaikan bug.

### Langkah Kontribusi

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Aplikasi ini adalah open-source software berlisensi [MIT License](https://opensource.org/licenses/MIT).

## Kontak & Dukungan

**Forum Programmer Kaputama**
- Website: forumprogrammerkaputama.my.id
- Institusi: STMIK Kaputama

Untuk pertanyaan, bug report, atau saran, silakan buat issue di repository ini.

## Pengembang

**PRAMANA AGUNG (agungcrackz)**

Aplikasi ini dikembangkan untuk Forum Programmer Kaputama, STMIK Kaputama.

---

Dibuat dengan Laravel untuk komunitas Forum Programmer Kaputama
