# Sistem Absensi Security Berbasis Web (Laravel)

Aplikasi absensi web untuk divisi **Security GPA** dengan fitur:
- Dropdown nama satpam + departemen dinamis (AJAX)
- Validasi geolocation (radius 100 meter dari kantor)
- Capture foto wajah via webcam
- Validasi waktu shift (7 jam/shift) dengan tolerasi keterlambatan

## Persyaratan

- PHP 8.2+ (Laragon sudah terpasang)
- Composer
- MySQL (Laragon)
- Browser modern dengan dukungan Geolocation & Webcam (HTTPS atau localhost)

## Instalasi Cepat (Laragon)

### 1. Database

**Opsi A — SQLite (default, langsung jalan):**
Database file sudah ada di `database/database.sqlite`. Tidak perlu setup tambahan.

**Opsi B — MySQL (sesuai spesifikasi):**
1. Start MySQL di Laragon (klik "Start All")
2. Buat database:
```sql
CREATE DATABASE security_absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
3. Ubah `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=security_absensi
DB_USERNAME=root
DB_PASSWORD=
```
4. Jalankan: `php artisan migrate:fresh --seed`

### 2. Setup awal (sekali saja)

```powershell
cd "C:\Users\tmot\Documents\Security App"
$env:Path = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;C:\laragon\bin\composer;" + $env:Path
php artisan migrate --seed
php artisan storage:link
```

### 3. Jalankan server

Double-click **`start.bat`** atau:

```powershell
php artisan serve
```

Buka browser: **http://127.0.0.1:8000**

## Struktur Database

| Tabel | Fungsi |
|-------|--------|
| `departments` | Departemen (Security GPA) |
| `shifts` | Jadwal shift (Pagi/Siang/Malam, 7 jam) |
| `employees` | Data satpam |
| `office_locations` | Koordinat kantor + radius (100m) |
| `attendances` | Record absensi + foto + GPS |

## Aturan Bisnis

### Shift & Waktu
- 1 shift = **7 jam**
- Absensi dibuka **30 menit sebelum** jam mulai shift
- Toleransi keterlambatan: **15 menit** setelah jam mulai
- Setelah batas toleransi → absensi **terkunci**

Contoh Shift Pagi (07:00):
- Absen dari: 06:30
- Batas absen: 07:15
- Shift selesai: 14:00

### Geolocation
- Sistem mengambil koordinat GPS browser
- Jarak dihitung dengan formula Haversine
- Jika > 100 meter dari kantor → absensi ditolak

### Foto Webcam
- Wajib ambil foto wajah sebelum absen
- Foto disimpan di `storage/app/public/attendances/`

## Menyesuaikan Koordinat Kantor

Edit file `database/seeders/AttendanceSeeder.php` bagian `OfficeLocation`, lalu:

```powershell
php artisan migrate:fresh --seed
```

Atau update langsung di database tabel `office_locations`.

## Data Sample (Seeder)

**Satpam:**
- Budi Santoso, Ahmad Wijaya (Shift Pagi)
- Rudi Hartono, Eko Prasetyo (Shift Siang)
- Joko Susilo, Agus Setiawan (Shift Malam)

**Koordinat kantor default:** Jakarta (-6.2087634, 106.8455990)

> Untuk testing lokal, ubah koordinat kantor ke lokasi GPS Anda saat ini.

## Halaman Aplikasi

| URL | Fungsi |
|-----|--------|
| `/` | Form absensi |
| `/absensi/riwayat` | Riwayat absensi |
| `/api/employees/{id}` | API detail karyawan (AJAX) |
| `POST /api/attendance` | Submit absensi |

## Arsitektur Kode

```
app/
├── Http/Controllers/AttendanceController.php
├── Models/ (Department, Employee, Shift, OfficeLocation, Attendance)
└── Services/
    ├── GeolocationService.php    # Haversine distance
    └── AttendanceService.php     # Validasi waktu, GPS, foto

resources/views/
├── layouts/app.blade.php
└── attendance/
    ├── index.blade.php           # Form + JS (GPS, Webcam, AJAX)
    └── history.blade.php
```

## Troubleshooting

**Kamera tidak muncul:** Izinkan akses kamera di browser (ikon gembok di address bar).

**GPS gagal:** Izinkan akses lokasi. Di production gunakan HTTPS.

**Absensi ditolak jarak:** Update koordinat kantor di database sesuai lokasi Anda.

**Absensi ditutup:** Periksa shift karyawan dan waktu saat ini vs batas toleransi.

## Lisensi

Proyek internal Security GPA.
