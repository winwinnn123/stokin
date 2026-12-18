# LAPORAN TEKNIS & ANALISIS KEBUTUHAN SISTEM
## PROYEK APLIKASI WEB SAAS: STOKIN

---

### I. ANALISIS KEBUTUHAN APLIKASI

#### 1. Masalah Bisnis yang Diselesaikan
Berdasarkan telaah operasional Usaha Mikro, Kecil, dan Menengah (UMKM), terdapat 5 kendala utama dalam pengelolaan inventaris:
1. **Pencatatan Stok Manual yang Rawan Human Error**: Kesalahan hitung buku catatan menyebabkan selisih antara pencatatan fisik dan catatan pembukuan.
2. **Ketiadaan Visibilitas Mutasi Keluar & Masuk**: Sulit melacak alasan berkurangnya persediaan (rusak, terjual, hilang, atau kedaluwarsa).
3. **Keterlambatan Restock (Stok Habis Mendadak)**: Hilangnya potensi penjualan karena tidak adanya indikator peringatan stok menipis secara proaktif.
4. **Ketidakteraturan Laporan Aset**: Sulit mengetahui total valuasi rupiah persediaan barang yang sedang tersimpan di gudang.
5. **Ketiadaan Batasan Akses Pegawai vs Pemilik**: Seluruh pegawai sering kali dapat melihat atau mengubah data sensitif tanpa adanya jejak audit (*audit trail*).

#### 2. Kebutuhan Fungsional (Functional Requirements)
- **FR-01 (Autentikasi & Registrasi Multi-Tenant)**: Sistem harus memfasilitasi pendaftaran mandiri pemilik toko UMKM beserta pembuatan otomatis data entitas usaha dalam satu transaksi database.
- **FR-02 (Role-Based Access Control)**: Sistem harus membedakan hak akses Super Admin, Pemilik Toko, dan Pegawai baik di level tampilan antarmuka maupun validasi server-side middleware.
- **FR-03 (Manajemen Katalog Produk & Kategori)**: Pengguna dapat mengelola kategori dan produk dengan atribut SKU unik per toko, nama, satuan, harga beli, dan ambang batas minimum.
- **FR-04 (Pencatatan Transaksi Stok Masuk & Keluar)**: Pengguna dapat mencatat stok masuk (menambah stok) dan stok keluar (mengurangi stok) dengan validasi konsistensi persediaan.
- **FR-05 (Validasi Integritas Stok)**: Sistem wajib menolak transaksi stok keluar jika kuantitas yang diminta melebihi stok yang tersedia (pencegahan stok negatif).
- **FR-06 (Riwayat & Audit Mutasi)**: Setiap transaksi persediaan wajib mencatat waktu, nomor bukti unik, pengguna penanggung jawab, saldo sebelum, dan saldo sesudah mutasi.
- **FR-07 (Status Peringatan Stok Otomatis)**: Menghitung status stok (*Aman*, *Menipis*, *Habis*) secara dinamis berdasarkan nilai stok aktual berbanding *minimum_stock*.
- **FR-08 (Laporan & Ekspor Data)**: Menghasilkan ringkasan mutasi barang dan laporan valuasi persediaan yang dapat diekspor ke format CSV (Excel).
- **FR-09 (Platform Super Admin)**: Mengawasi status keaktifan toko penyewa (tenant) dan metrik statistik global sistem.

#### 3. Kebutuhan Nonfungsional (Non-Functional Requirements)
- **NFR-01 (Data Isolation)**: Keamanan multi-tenancy di mana data antar penyewa dijamin tidak dapat saling diakses atau dimanipulasi dengan modifikasi URL/parameter ID (*Broken Object Level Authorization - BOLA prevention*).
- **NFR-02 (Data Consistency & Concurrency)**: Penggunaan *database transaction* dan *pessimistic locking* (`lockForUpdate`) untuk menghindari kondisi balapan (*race condition*) pada kuantitas stok barang.
- **NFR-03 (Responsiveness & Usability)**: Antarmuka yang bersih, responsif, dan dominan warna putih dengan aksen hijau (*emerald*) ramah pengguna untuk perangkat mobile dan desktop.

---

### II. PERANCANGAN DATABASE & ENTITY RELATIONSHIP (ERD)

#### 1. Diagram Relasi Entitas (Mermaid)
```mermaid
erDiagram
    USERS ||--o{ STORE_USER : "terdaftar pada"
    STORES ||--o{ STORE_USER : "memiliki anggota"
    STORES ||--o{ CATEGORIES : "mengelompokkan"
    STORES ||--o{ PRODUCTS : "memiliki katalog"
    CATEGORIES ||--o{ PRODUCTS : "mengklasifikasi"
    STORES ||--o{ STOCK_TRANSACTIONS : "mencatat mutasi"
    USERS ||--o{ STOCK_TRANSACTIONS : "membuat transaksi"
    STOCK_TRANSACTIONS ||--o{ STOCK_TRANSACTION_ITEMS : "memuat rincian"
    PRODUCTS ||--o{ STOCK_TRANSACTION_ITEMS : "dikenai mutasi"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum global_role "superadmin, user"
        timestamps created_at
    }

    STORES {
        bigint id PK
        string name
        string code UK
        string phone
        text address
        boolean is_active
        timestamps created_at
    }

    STORE_USER {
        bigint id PK
        bigint store_id FK
        bigint user_id FK
        enum role "owner, staff"
        boolean is_active
        timestamps created_at
    }

    CATEGORIES {
        bigint id PK
        bigint store_id FK
        string name
        text description
        timestamps created_at
    }

    PRODUCTS {
        bigint id PK
        bigint store_id FK
        bigint category_id FK
        string sku
        string name
        string unit
        integer stock
        integer minimum_stock
        decimal purchase_price
        datetime deleted_at
        timestamps created_at
    }

    STOCK_TRANSACTIONS {
        bigint id PK
        bigint store_id FK
        bigint user_id FK
        string transaction_number UK
        enum type "in, out, adjustment"
        date transaction_date
        string reference_number
        string supplier_or_recipient
        string reason
        text notes
        timestamps created_at
    }

    STOCK_TRANSACTION_ITEMS {
        bigint id PK
        bigint stock_transaction_id FK
        bigint product_id FK
        integer quantity
        integer stock_before
        integer stock_after
        decimal unit_price
        timestamps created_at
    }
```

---

### III. IMPLEMENTASI ARSITEKTUR KEAMANAN & MULTI-TENANCY

1. **Middleware Tenant (`EnsureTenantAccess`)**:
   - Memastikan pengguna yang login terikat pada toko aktif.
   - Mengambil data toko yang sah dari session dan pivot database `store_user` dengan filter `stores.is_active = true` dan `store_user.is_active = true`.
2. **Middleware RBAC (`EnsureRole`)**:
   - Memeriksa peran pengguna dalam toko aktif (`owner` atau `staff`).
   - Mencegah *privilege escalation* seperti staf yang mencoba menambah staf lain atau pemilik toko yang mencoba membuka panel Super Admin.
3. **Pemberian Hak Bebas Manipulasi Stok**:
   - Nilai kolom `stock` pada tabel `products` sengaja tidak ditampilkan sebagai field input yang bisa diedit langsung pada form `ProductController::update`. Perubahan saldo fisik diwajibkan melalui `StockTransactionController`.
4. **Rumus Mutasi Persediaan**:
   $$\text{Stok Akhir} = \text{Stok Awal} + \text{Stok Masuk} - \text{Stok Keluar}$$
   Rumus ini dijamin konsisten dengan verifikasi nilai pada setiap baris `StockTransactionItem`.

