# Sistem Informasi Arsip Digital

Aplikasi web untuk pengelolaan dan pencarian daftar arsip statis berbasis CodeIgniter 4. Dibangun untuk memudahkan pengelolaan arsip digital instansi/OPD dengan fitur upload, preview, pencarian, dan pelaporan.

---

## Fitur Utama

**Publik**
- Beranda dengan pencarian arsip
- Pencarian arsip dengan filter kategori, instansi, dan tahun
- Detail arsip dengan preview dokumen (PDF, Word, Excel, Gambar)
- Preview fullscreen dokumen

**Admin**
- Manajemen daftar arsip (tambah, edit, hapus)
- Manajemen kategori arsip
- Manajemen instansi/OPD
- Laporan per hari (detail waktu jam:menit), per bulan, per tahun
- Laporan semua arsip dengan filter instansi
- Export laporan ke Excel (.xlsx) dan cetak PDF

---

## Teknologi

- **Framework**: CodeIgniter 4
- **PHP**: 8.1+
- **Database**: MySQL 8
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **Excel Export**: PhpSpreadsheet

---

## Instalasi

### 1. Clone / Download

```bash
git clone <repo-url>
cd Daftar_Arsip_digital
```

### 2. Install Dependencies

```bash
composer install
composer require phpoffice/phpspreadsheet
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` (atau edit langsung file `.env`):

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/Daftar_Arsip_digital/public/'
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = localhost
database.default.database = Daftar_Arsip_digital
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Import Database

Import file SQL ke MySQL:

```bash
mysql -u root -p Daftar_Arsip_digital < daftar_arsip_digital.sql
```

Atau melalui phpMyAdmin: buat database `Daftar_Arsip_digital` lalu import file `daftar_arsip_digital.sql`.

### 5. Konfigurasi Folder Writable

Pastikan folder berikut dapat ditulis oleh web server:

```
writable/
public/uploads/
```

```bash
chmod -R 775 writable/
chmod -R 775 public/uploads/
```

### 6. Konfigurasi Web Server

**Apache (WAMP/XAMPP)**: Pastikan `mod_rewrite` aktif. File `.htaccess` sudah tersedia di folder `public/`.

Akses aplikasi di: `http://localhost/Daftar_Arsip_digital/public/`

---

## Login Admin

| Username | Password | Role |
|----------|----------|------|
| admin | Bidangarsip123 | Super Admin |

Akses panel admin: `http://localhost/Daftar_Arsip_digital/public/admin/login`

---

## Struktur Database

| Tabel | Keterangan |
|-------|------------|
| `admin` | Data pengguna admin |
| `daftar_arsip` | Data arsip digital |
| `kategori` | Kategori arsip |
| `instansi` | Data instansi/OPD |
| `arsip_kategori` | Relasi arsip dan kategori (many-to-many) |

---

## Format File yang Didukung

Upload dan preview mendukung format: `PDF`, `DOC`, `DOCX`, `XLS`, `XLSX`, `JPG`, `JPEG`, `PNG`

Ukuran maksimal upload: **10 MB**

---

## Zona Waktu

Aplikasi menggunakan zona waktu **Asia/Jakarta (WIB)**. Untuk mengubah ke zona waktu lain:

- WITA: `Asia/Makassar`
- WIT: `Asia/Jayapura`

Edit di `app/Config/App.php`:
```php
public string $appTimezone = 'Asia/Jakarta';
```
