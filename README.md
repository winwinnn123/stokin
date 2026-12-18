# StokIn — Platform Manajemen Stok untuk UMKM Berbasis SaaS

## A. Informasi Proyek

- **Nama Aplikasi**: StokIn — Platform Manajemen Stok untuk UMKM Berbasis SaaS
- **Deskripsi Singkat**: StokIn adalah aplikasi web manajemen persediaan barang (*inventory management*) berbasis *Software-as-a-Service* (SaaS) *multi-tenant* untuk pelaku Usaha Mikro, Kecil, dan Menengah (UMKM). Satu platform dapat digunakan oleh banyak toko UMKM sekaligus dengan pemisahan data yang ketat per toko (`store_id`).
- **Tujuan Aplikasi**:
  1. Menggantikan pencatatan stok manual yang rawan kesalahan hitung.
  2. Mencatat pergerakan barang masuk (*inbound*) dan barang keluar (*outbound*) secara teraudit beserta riwayat saldo sebelum dan sesudah transaksi.
  3. Memberikan peringatan dini untuk produk dengan stok menipis atau habis.
  4. Menyediakan laporan persediaan serta ekspor CSV yang akurat per toko.
  5. Menerapkan autentikasi berbasis database dan *Role-Based Access Control* (RBAC) untuk tiga peran: **Super Admin**, **Pemilik Toko**, dan **Pegawai**.
- **Teknologi yang Digunakan**:
  - **Backend**: PHP 8.1+, Laravel Framework 10.50.4, Eloquent ORM
  - **Database**: SQLite (default siap pakai) & kompatibel MySQL/MariaDB
  - **Frontend**: Laravel Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js, Vanilla JavaScript
  - **Pengujian**: PHPUnit 10 (`php artisan test`)

---

## B. Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek StokIn di lingkungan lokal:

### 1. Menyiapkan Folder Proyek
Clone repositori atau buka direktori proyek:
```bash
cd "D:\stokin (1)\stokin"
```

### 2. Instalasi Dependensi PHP (Composer)
```bash
composer install
```

### 3. Dependensi Frontend
Aset tampilan utama menggunakan Bootstrap 5, Bootstrap Icons, Chart.js (CDN), serta CSS/JS statis di `public/css/` dan `public/js/` sehingga aplikasi langsung berjalan tanpa proses *build*. Jika ingin mengompilasi aset via Vite secara opsional:
```bash
npm install
npm run build
```

### 4. Konfigurasi File `.env`
Jika file `.env` belum tersedia, salin dari `.env.example` dan buat kunci aplikasi:
```bash
copy .env.example .env
php artisan key:generate
```
**Opsi A — Menggunakan SQLite (siap pakai, default proyek saat ini):**
```env
APP_NAME=StokIn
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```
*(Dengan tidak mengisi `DB_DATABASE`, Laravel otomatis memakai `database/database.sqlite`.)*

**Opsi B — Menggunakan MySQL:**
1. Buat database baru melalui MySQL CLI / phpMyAdmin:
   ```sql
   CREATE DATABASE stokin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Sesuaikan `.env` dengan kredensial lokal Anda (jangan pernah mengunggah `.env` ke repositori publik):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stokin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5. Menjalankan Migration
```bash
php artisan migrate
```

### 6. Menjalankan Seeder Data Demonstrasi
```bash
php artisan db:seed
```
*(Jika ingin mereset database dan mengisi ulang data demo dari awal: `php artisan migrate:fresh --seed`.)*

### 7. Menjalankan Aplikasi Laravel
```bash
php artisan serve
```

### 8. Mengakses Aplikasi melalui Browser
Buka browser dan kunjungi:
- **Beranda / Portal Utama**: `http://127.0.0.1:8000`
- **Login Pengelola UMKM (Pemilik & Pegawai)**: `http://127.0.0.1:8000/login`
- **Portal Login Super Admin**: `http://127.0.0.1:8000/admin/login`

#### Akun Demonstrasi Lokal (Hasil Seeder)
| Peran | Email | Kata Sandi | Portal Login |
|---|---|---|---|
| **Super Admin** | `admin@stokin.id` | `password123` | `/admin/login` |
| **Pemilik Toko 1** (*Toko Berkah Sembako*) | `budi@berkah.com` | `password123` | `/login` |
| **Pegawai Toko 1** (*Toko Berkah Sembako*) | `ahmad@berkah.com` | `password123` | `/login` |
| **Pemilik Toko 2** (*Warung Barokah Snack*) | `siti@barokah.com` | `password123` | `/login` |

---

## C. Struktur Proyek

| Direktori | Fungsi |
|---|---|
| `app/` | Berisi logika inti aplikasi: `Models/` (`User`, `Store`, `Category`, `Product`, `StockTransaction`, `StockTransactionItem`), `Http/Controllers/` (`AuthController`, `DashboardController`, `ProductController`, `CategoryController`, `StockTransactionController`, `ReportController`, `NotificationController`, `StaffController`, `StoreSettingsController`, `SuperAdminController`, `PageController`), serta `Http/Middleware/` (`Authenticate`, `EnsureTenantAccess`, `EnsureRole`, `PreventBackHistory`). |
| `bootstrap/` | Skrip inisialisasi kerangka Laravel (`app.php`) dan cache layanan internal. |
| `config/` | Berkas konfigurasi aplikasi (`app.php`, `auth.php`, `database.php`, `session.php`, dll.). |
| `database/` | Berisi `migrations/` (skema tabel), `seeders/` (`DatabaseSeeder.php`), `factories/`, dan berkas `database.sqlite`. |
| `docs/` | Menyimpan aset dokumentasi termasuk `docs/screenshots/` hasil tangkapan layar aplikasi. |
| `public/` | *Document root* web server (`index.php`), CSS kustom (`css/stokin-app.css`, `css/stokin-public.css`), dan skrip JS (`js/password-toggle.js`, `js/product-crud.js`, `js/stokin-home.js`). |
| `resources/` | Berkas tampilan Blade (`views/layouts/`, `views/auth/`, `views/dashboard/`, `views/products/`, `views/categories/`, `views/transactions/`, `views/notifications/`, `views/reports/`, `views/staff/`, `views/settings/`, `views/superadmin/`, `views/pages/`, `views/errors/`). |
| `routes/` | Definisi rute web pada `web.php` dan API pada `api.php`. |
| `storage/` | Penyimpanan file log aplikasi, cache framework, dan sesi file. |
| `tests/` | Pengujian otomatis PHPUnit pada `tests/Unit/` dan `tests/Feature/` (`ExampleTest.php`, `PortalLoginTest.php`, `StokInCoreTest.php`, `FinalizationVerificationTest.php`). |

---

## D. Endpoint dan Route

Daftar seluruh route aktual pada aplikasi (diperiksa dari `routes/web.php`, `routes/api.php`, dan `php artisan route:list`):

### 1. Rute Publik & Autentikasi
| Method | URL / Route | Nama Route | Fungsi Endpoint | Middleware / Hak Akses |
|---|---|---|---|---|
| `GET\|HEAD` | `/` | `home` | Beranda publik atau redirect otomatis ke dashboard sesuai role | `web` |
| `GET\|HEAD` | `/kebijakan-privasi` | `pages.privacy` | Halaman kebijakan privasi | `web` |
| `GET\|HEAD` | `/syarat-ketentuan` | `pages.terms` | Halaman syarat dan ketentuan | `web` |
| `GET\|HEAD` | `/login` | `login` | Form login Pemilik & Pegawai Toko | `web`, `guest` |
| `POST` | `/login` | — | Proses autentikasi Pemilik & Pegawai | `web`, `guest` |
| `GET\|HEAD` | `/admin/login` | `admin.login` | Form login khusus Super Admin | `web`, `guest` |
| `POST` | `/admin/login` | `admin.login.submit` | Proses autentikasi Super Admin | `web`, `guest`, `throttle:10,1` |
| `GET\|HEAD` | `/register` | `register` | Form registrasi Pemilik & Toko baru | `web`, `guest` |
| `POST` | `/register` | — | Proses registrasi akun pemilik & toko | `web`, `guest` |
| `POST` | `/logout` | `logout` | Mengakhiri sesi & redirect ke `/login` | `web`, `auth` |

### 2. Rute Super Admin
| Method | URL / Route | Nama Route | Fungsi Endpoint | Middleware / Hak Akses |
|---|---|---|---|---|
| `GET\|HEAD` | `/superadmin/dashboard` | `superadmin.dashboard` | Dashboard statistik global & daftar toko | `web`, `auth`, `no.cache`, `role:superadmin` |
| `GET\|HEAD` | `/superadmin/stores/{id}` | `superadmin.stores.show` | Halaman detail profil & pengguna toko | `web`, `auth`, `no.cache`, `role:superadmin` |
| `POST` | `/superadmin/stores/{id}/toggle-status` | `superadmin.stores.toggle-status` | Mengaktifkan / menonaktifkan toko | `web`, `auth`, `no.cache`, `role:superadmin` |
| `GET\|HEAD` | `/superadmin/stores/{id}/impersonate` | `superadmin.stores.impersonate` | Redirect ke detail toko di Panel Super Admin | `web`, `auth`, `no.cache`, `role:superadmin` |

### 3. Rute Operasional Toko (Pemilik & Pegawai)
| Method | URL / Route | Nama Route | Fungsi Endpoint | Middleware / Hak Akses |
|---|---|---|---|---|
| `GET\|HEAD` | `/dashboard` | `dashboard` | Dashboard persediaan & grafik mutasi toko | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/notifications` | `notifications.index` | Daftar produk stok habis & menipis | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/products` | `products.index` | Daftar, pencarian, filter & pagination produk | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/products/{id}/detail` | `products.show` | Detail produk & kartu riwayat mutasi | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/transactions/in` | `transactions.stock_in` | Form catat stok masuk | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `POST` | `/transactions/in` | — | Simpan transaksi stok masuk | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/transactions/out` | `transactions.stock_out` | Form catat stok keluar | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `POST` | `/transactions/out` | — | Simpan transaksi stok keluar (validasi anti-minus) | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/transactions/history` | `transactions.history` | Riwayat transaksi persediaan | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |
| `GET\|HEAD` | `/transactions/{id}` | `transactions.show` | Detail bukti transaksi | `web`, `auth`, `no.cache`, `tenant`, `role:owner,staff` |

### 4. Rute Khusus Pemilik Toko (`owner`)
| Method | URL / Route | Nama Route | Fungsi Endpoint | Middleware / Hak Akses |
|---|---|---|---|---|
| `GET\|HEAD` | `/products/create` | `products.create` | Form tambah produk baru | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `POST` | `/products` | `products.store` | Simpan produk baru | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/products/{id}/edit` | `products.edit` | Form ubah data produk | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `PUT` | `/products/{id}` | `products.update` | Perbarui data produk | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `DELETE` | `/products/{id}` | `products.destroy` | Hapus / arsipkan produk (*soft delete*) | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/categories` | `categories.index` | Daftar & filter kategori | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `POST` | `/categories` | `categories.store` | Tambah kategori baru | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `PUT` | `/categories/{id}` | `categories.update` | Perbarui kategori | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `DELETE` | `/categories/{id}` | `categories.destroy` | Hapus kategori | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/reports` | `reports.index` | Halaman laporan persediaan & mutasi | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/reports/export` | `reports.export` | Ekspor laporan dalam format CSV | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/staff` | `staff.index` | Halaman manajemen pegawai toko | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `POST` | `/staff` | `staff.store` | Tambah akun pegawai baru | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `POST` | `/staff/{id}/toggle-status` | `staff.toggle-status` | Aktifkan / nonaktifkan akun pegawai | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `DELETE` | `/staff/{id}` | `staff.destroy` | Hapus pegawai dari toko | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `GET\|HEAD` | `/settings/store` | `settings.store` | Form pengaturan profil toko | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |
| `PUT` | `/settings/store` | `settings.store.update` | Simpan pembaruan profil toko | `web`, `auth`, `no.cache`, `tenant`, `role:owner` |

### 5. Rute API Bawaan
| Method | URL / Route | Nama Route | Fungsi Endpoint | Middleware / Hak Akses |
|---|---|---|---|---|
| `GET\|HEAD` | `/api/user` | — | Mengambil data user terautentikasi via Sanctum | `api`, `auth:sanctum` |

---

## E. Screenshot Aplikasi

Seluruh tangkapan layar berikut diambil langsung dari aplikasi yang berjalan di `http://127.0.0.1:8000` dan disimpan di `docs/screenshots/`:

1. **Halaman Login (dengan tombol tampilkan/sembunyikan kata sandi)**  
   ![Halaman Login](docs/screenshots/01-login.png)

2. **Halaman Dashboard & Tampilan Pemilik Toko**  
   ![Dashboard Pemilik Toko](docs/screenshots/02-dashboard-pemilik.png)

3. **Halaman Data Produk**  
   ![Daftar Produk](docs/screenshots/03-produk-list.png)

4. **Form Tambah Produk**  
   ![Form Tambah Produk](docs/screenshots/04-produk-tambah.png)

5. **Tampilan Empty State (Belum Ada Produk & Hasil Pencarian Kosong)**  
   ![Empty State Belum Ada Produk](docs/screenshots/05-produk-empty-state.png)  
   ![Empty State Pencarian Kosong](docs/screenshots/05b-produk-pencarian-kosong.png)

6. **Tampilan Error / Validasi Formulir Produk**  
   ![Error Validasi Produk](docs/screenshots/06-produk-error-validasi.png)

7. **Tampilan Loading State CRUD Produk**  
   ![Loading State CRUD Produk](docs/screenshots/07-produk-loading.png)

8. **Tampilan Super Admin (Sidebar & Dashboard Khusus Platform)**  
   ![Dashboard Super Admin](docs/screenshots/08-superadmin-dashboard.png)

9. **Tampilan Pegawai Toko (Sidebar & Dashboard Operasional Terbatas)**  
   ![Dashboard Pegawai](docs/screenshots/09-pegawai-dashboard.png)

---

## F. Bukti Uji Coba

Pengujian dilakukan menggunakan **Laravel PHPUnit Test Suite** (`php artisan test` -> **32 passed, 202 assertions**) serta verifikasi tampilan langsung pada browser headless:

| No | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| 1 | Login dengan akun valid | Buka `/login`, masukkan `budi@berkah.com` & `password123` (atau `/admin/login` untuk `admin@stokin.id`), lalu submit. | Autentikasi berhasil dan diarahkan ke dashboard sesuai peran (`/dashboard` atau `/superadmin/dashboard`). | User terautentikasi ke database dan diarahkan ke dashboard sesuai role masing-masing. | **Berhasil** |
| 2 | Login dengan password salah | Buka `/login`, isi email valid dengan kata sandi salah, lalu klik Masuk. | Login ditolak, sesi tetap guest, dan tampil pesan error validasi. | Redirect kembali ke `/login` dengan pesan error *"Email atau kata sandi yang Anda masukkan salah."* | **Berhasil** |
| 3 | Logout & cegah tombol Back | Login, buka `/dashboard`, klik tombol Keluar (`POST /logout`), lalu akses `/dashboard` lagi. | Sesi dihapus, header `Cache-Control: no-store, no-cache` aktif, akses `/dashboard` redirect ke `/login`. | Sesi terhapus, header anti-cache terpasang, akses ulang `/dashboard` langsung dialihkan ke `/login`. | **Berhasil** |
| 4 | Mengakses dashboard tanpa login | Akses langsung `/dashboard`, `/products`, dan `/superadmin/dashboard` tanpa login. | Pengguna belum login tidak dapat membuka halaman terproteksi dan diarahkan ke form login. | `/dashboard` & `/products` redirect ke `/login`; `/superadmin/dashboard` redirect ke `/admin/login`. | **Berhasil** |
| 5 | Mengakses dashboard setelah login | Login sebagai Pemilik Toko lalu buka `/dashboard`. | Halaman dashboard tampil dengan statistik stok aktual dari database. | Status `200 OK`, menampilkan kartu statistik, grafik Chart.js, peringatan restock, dan transaksi terbaru. | **Berhasil** |
| 6 | Loading state CRUD produk | Buka `/products`, `/products/create`, `/products/{id}/edit`, lalu submit form. | Indikator loading muncul, tombol submit dinonaktifkan, dan pengiriman ganda dicegah. | `product-crud.js` menonaktifkan tombol submit, menampilkan spinner & pesan proses, serta mencegah double-submit. | **Berhasil** |
| 7 | Error state CRUD produk | Submit form tambah produk kosong / nilai negatif / SKU duplikat. | Validasi server-side muncul di atas form dan di tiap field yang bermasalah. | Redirect kembali dengan alert error dan pesan kesalahan per kolom (`is-invalid` + `.invalid-feedback`), serta error handler dengan tombol Coba Lagi pada index. | **Berhasil** |
| 8 | Empty state CRUD produk | Buka `/products` pada toko tanpa produk dan buka `/products?search=tidak-ada`. | Tampil pesan *"Belum ada produk"* + tombol *Tambah Produk* saat kosong, dan *"Produk tidak ditemukan"* saat pencarian nihil. | Kedua kondisi empty state tampil berbeda dan informatif sesuai tangkapan layar `05` dan `05b`. | **Berhasil** |
| 9 | CRUD produk | Tambah produk baru, lihat detail, ubah nama/harga (sambil mengirim `stock=999`), lalu hapus produk. | Produk tersimpan, detail tampil, `stock` tetap terlindungi (`0`), dan delete melakukan soft-delete. | Create, Read, Update (tanpa ubah stok langsung), dan Soft Delete berjalan tanpa error. | **Berhasil** |
| 10 | Perbedaan UI berdasarkan role | Login bergantian sebagai Super Admin, Pemilik Toko, dan Pegawai Toko. | Sidebar, tombol aksi, dan judul dashboard menyesuaikan izin tiap peran. | Super Admin hanya melihat menu platform; Pemilik melihat menu penuh toko; Pegawai hanya melihat operasional tanpa Kategori, Laporan, Pegawai, dan Profil Toko. | **Berhasil** |
| 11 | Pencegahan akses fitur berdasarkan role | Pegawai akses `/staff`, `/categories`, `/reports`, `/products/create`, `/superadmin/dashboard`; Owner akses `/superadmin/dashboard`; Super Admin akses `/dashboard`. | Seluruh akses di luar hak peran ditolak di backend dengan HTTP `403`. | Semua percobaan akses URL langsung di luar peran ditolak dengan status `403 Forbidden`. | **Berhasil** |
| 12 | Pemisahan data antar toko | Pemilik Toko 1 membuka `/products` dan mencoba mengakses ID produk/kategori Toko 2 lewat URL & form transaksi. | Data Toko 2 tidak muncul di Toko 1 dan manipulasi ID URL menghasilkan `404`. | Daftar hanya menampilkan milik Toko 1; akses ID Toko 2 mengembalikan `404 Not Found` dan stok Toko 2 tetap aman. | **Berhasil** |
