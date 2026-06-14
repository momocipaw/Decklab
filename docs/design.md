# Dokumen Spesifikasi Fungsional — DeckLab

> **Versi**: 1.0  
> **Tanggal**: 21 Mei 2026  
> **Teknologi**: Laravel 11 · Filament 3 · SQLite · TailwindCSS · Vite  

---

## 1. Ringkasan Sistem

**DeckLab** adalah platform e-commerce berbasis web untuk penjualan dan kustomisasi komponen skateboard. Sistem mendukung **hybrid checkout** di mana pelanggan dapat melakukan checkout sebagai tamu (**guest checkout**) atau membuat akun pelanggan (**customer checkout**) untuk kemudahan pengisian data otomatis dan pelacakan pesanan. Selain itu, sistem menyediakan **admin panel** berbasis Filament untuk pengelolaan produk, pesanan, pembayaran, dan alur produksi.

### Aktor Utama

| Aktor | Deskripsi | Akses |
|-------|-----------|-------|
| **Guest (Pengunjung)** | Menelusuri katalog, kustomisasi produk, menambahkan ke keranjang, checkout sebagai tamu, dan mengunggah bukti pembayaran. Tidak memerlukan login. | Halaman publik |
| **Customer (Pelanggan)** | Memiliki semua kemampuan Guest, ditambah registrasi & login, checkout dengan data otomatis (auto-fill), melihat riwayat pesanan, serta memperbarui profil akun. | Halaman publik & `/account/*` |
| **Admin** | Mengelola master data produk, memproses pesanan, mengonfirmasi pembayaran, memantau alur produksi, dan melihat dashboard statistik penjualan. | `/admin` (Filament Panel) |

### Use Case Diagram

```mermaid
graph TB
    %% Actors
    subgraph Actors
        Guest[Guest / Pengunjung]
        Customer[Customer / Pelanggan]
        Admin[Admin]
    end

    %% Use Cases
    subgraph "DeckLab System"
        UC_Browse([Browse Katalog & Selection])
        UC_Custom([Kustomisasi Komponen])
        UC_Cart([Kelola Keranjang Belanja])
        UC_CO_Guest([Checkout sebagai Guest])
        UC_CO_Cust([Checkout sebagai Customer])
        UC_Register([Registrasi & Login Akun])
        UC_Upload([Upload Bukti Transfer])
        UC_History([Lihat Riwayat Pesanan])
        UC_Profile([Kelola Profil Akun])
        
        %% Admin Use Cases
        UC_Manage_Prod([Kelola Data Master Produk])
        UC_Confirm_Pay([Verifikasi Bukti & Konfirmasi Pembayaran])
        UC_Production([Kelola Alur Produksi & QC])
        UC_Dashboard([Pantau Dashboard & Statistik])
    end

    %% Connections for Guest
    Guest --> UC_Browse
    Guest --> UC_Custom
    Guest --> UC_Cart
    Guest --> UC_CO_Guest
    Guest --> UC_Upload
    Guest --> UC_Register

    %% Connections for Customer
    Customer --> UC_Browse
    Customer --> UC_Custom
    Customer --> UC_Cart
    Customer --> UC_CO_Cust
    Customer --> UC_Upload
    Customer --> UC_History
    Customer --> UC_Profile

    %% Connections for Admin
    Admin --> UC_Manage_Prod
    Admin --> UC_Confirm_Pay
    Admin --> UC_Production
    Admin --> UC_Dashboard
```

### Visual Diagram

![Use Case Diagram DeckLab — Hybrid Checkout](file:///d:/DESKTOP/DeckLab/Web_decklab/docs/usecase_diagram.png)

---

## 2. Daftar Entitas (Models)

### 2.1 User

**Tabel**: `users`  
**Model**: [`User.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/User.php)  
**Deskripsi**: Menyimpan data pengguna (khusus admin). Implementasi `FilamentUser` untuk akses panel admin.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama pengguna |
| `email` | string | Email unik |
| `role` | enum(`admin`, `pengguna`) | Peran pengguna, default `pengguna` |
| `password` | string | Hashed password |
| `email_verified_at` | datetime | Waktu verifikasi email |
| `remember_token` | string | Token "remember me" |

**Aturan bisnis**:
- Hanya user dengan `role = 'admin'` yang dapat mengakses Filament admin panel.

---

### 2.2 Customer

**Tabel**: `customers`  
**Model**: [`Customer.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Customer.php)  
**Deskripsi**: Menyimpan data akun pelanggan terdaftar (terpisah dari admin).

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama pelanggan |
| `email` | string | Email unik |
| `password` | string | Hashed password |
| `phone` | string | Nomor telepon pelanggan, nullable |
| `address` | text | Alamat pengiriman default, nullable |
| `shipping_zone` | string | Zona pengiriman default, nullable |
| `remember_token` | string | Token "remember me" |

**Aturan bisnis**:
- Digunakan untuk autentikasi pelanggan di halaman publik (Guard `customer`).
- Pelanggan terdaftar mendapat auto-fill saat checkout dan akses ke riwayat pesanan.

---

### 2.3 Deck

**Tabel**: `decks`  
**Model**: [`Deck.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Deck.php)  
**Deskripsi**: Komponen papan skateboard. Mendukung kustomisasi visual.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama deck |
| `sku` | string | Stock Keeping Unit |
| `size` | decimal(5,2) | Ukuran deck (e.g. 7.80, 8.00, 8.25) |
| `price` | decimal(12,2) | Harga dalam Rupiah |
| `stock` | integer | Jumlah stok, default 0 |
| `length` | decimal(6,3) | Panjang (inci), nullable |
| `width` | decimal(6,3) | Lebar (inci), nullable |
| `wheelbase` | decimal(6,3) | Jarak wheelbase (inci), nullable |
| `nose` | decimal(6,3) | Panjang nose (inci), nullable |
| `tail` | decimal(6,3) | Panjang tail (inci), nullable |
| `description` | text | Deskripsi produk, nullable |
| `image` | string | Path gambar produk, nullable |
| `is_active` | boolean | Aktif/nonaktif, default `true` |

**Scope**: `active()` — filter produk aktif saja.

---

### 2.4 Wheel

**Tabel**: `wheels`  
**Model**: [`Wheel.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Wheel.php)  
**Deskripsi**: Komponen roda skateboard. Mendukung kustomisasi visual.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama wheel |
| `sku` | string | Stock Keeping Unit |
| `hardness_type` | string | Tipe kekerasan (soft/medium/hard) |
| `durometer` | string | Nilai durometer |
| `price` | decimal(12,2) | Harga dalam Rupiah |
| `stock` | integer | Jumlah stok |
| `grip_level` | string | Level grip |
| `speed_level` | string | Level kecepatan |
| `best_for` | string | Rekomendasi penggunaan |
| `feel` | string | Deskripsi feel |
| `description` | text | Deskripsi produk |
| `image` | string | Path gambar produk |
| `is_active` | boolean | Aktif/nonaktif |

**Scope**: `active()` — filter produk aktif saja.

---

### 2.5 Truck

**Tabel**: `trucks`  
**Model**: [`Truck.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Truck.php)  
**Deskripsi**: Komponen truck skateboard. **Tidak mendukung kustomisasi** — hanya beli langsung.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama truck |
| `sku` | string | Stock Keeping Unit |
| `type` | string | Tipe truck (`standard`, `hollow`, `titanium`) |
| `price` | decimal(12,2) | Harga dalam Rupiah |
| `stock` | integer | Jumlah stok |
| `description` | text | Deskripsi produk |
| `image` | string | Path gambar produk |
| `brand_image` | string | Gambar brand/logo |
| `is_active` | boolean | Aktif/nonaktif |

**Scope**: `active()` — filter produk aktif saja.

---

### 2.6 Griptape

**Tabel**: `griptapes`  
**Model**: [`Griptape.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Griptape.php)  
**Deskripsi**: Komponen griptape skateboard. Mendukung kustomisasi visual.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `name` | string | Nama griptape |
| `sku` | string | Stock Keeping Unit |
| `price` | decimal(12,2) | Harga dalam Rupiah |
| `stock` | integer | Jumlah stok |
| `description` | text | Deskripsi produk |
| `image` | string | Path gambar produk |
| `is_active` | boolean | Aktif/nonaktif |

**Scope**: `active()` — filter produk aktif saja.

---

### 2.7 Order

**Tabel**: `orders`  
**Model**: [`Order.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Order.php)  
**Deskripsi**: Menyimpan data pesanan pelanggan. Mendukung guest checkout dan customer checkout.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `customer_id` | bigint (FK → customers) | ID Pelanggan (nullable, null jika guest checkout) |
| `order_number` | string (unique) | Format: `DL-YYYYMMDD-XXXX` |
| `customer_name` | string | Nama pelanggan |
| `customer_email` | string | Email pelanggan |
| `customer_phone` | string | Nomor telepon pelanggan |
| `status` | enum | Status pesanan (lihat State Machine) |
| `subtotal` | decimal(12,2) | Subtotal sebelum ongkir |
| `shipping_cost` | decimal(12,2) | Biaya pengiriman (default Rp 25.000) |
| `total` | decimal(12,2) | Total pembayaran |
| `payment_method` | string | Metode pembayaran, default `bank_transfer` |
| `bank_destination` | string | Bank tujuan (`mandiri`, `bca`, `bri`) |
| `payment_status` | enum(`unpaid`, `paid`, `failed`, `refunded`) | Status pembayaran |
| `shipping_address` | text | Alamat pengiriman |
| `shipping_zone` | string | Zona pengiriman |
| `delivery_notes` | text | Catatan pengiriman, nullable |

**State Machine — Status Pesanan**:

```
pending → confirmed → in_production → quality_check → packing → shipped → delivered
   ↓                                                                         
cancelled
```

| Status | Label (ID) | Warna |
|--------|------------|-------|
| `pending` | Menunggu Pembayaran | warning |
| `confirmed` | Pembayaran Dikonfirmasi | info |
| `in_production` | Dalam Produksi | primary |
| `quality_check` | Quality Check | info |
| `packing` | Packing | info |
| `shipped` | Dikirim | success |
| `delivered` | Selesai | success |
| `cancelled` | Dibatalkan | danger |

**Informasi Bank Transfer**:

| Bank | Nomor Rekening | Atas Nama |
|------|---------------|-----------|
| Bank Mandiri | 1370-0123-4567-89 | PT. DeckLab Indonesia |
| Bank BCA | 012-345-6789 | PT. DeckLab Indonesia |
| Bank BRI | 0987-01-012345-56-7 | PT. DeckLab Indonesia |

---

### 2.8 OrderItem

**Tabel**: `order_items`  
**Model**: [`OrderItem.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/OrderItem.php)  
**Deskripsi**: Item individual dalam sebuah pesanan. Menggunakan polymorphic pattern (product_type + product_id).

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `order_id` | bigint (FK → orders) | Referensi ke Order |
| `product_type` | string | Tipe produk (`deck`, `wheel`, `truck`, `griptape`) |
| `product_id` | bigint | ID produk pada tabel terkait |
| `quantity` | integer | Jumlah pesanan |
| `unit_price` | decimal(12,2) | Harga satuan produk |
| `customization_price` | decimal(12,2) | Harga kustomisasi tambahan |
| `customization_data` | json | Snapshot data kustomisasi |
| `total_price` | decimal(12,2) | `(unit_price + customization_price) × quantity` |

**Polymorphic resolution**: `product_type` → `deck`/`wheel`/`truck`/`griptape` → model terkait.

---

### 2.9 ItemCustomization

**Tabel**: `item_customizations`  
**Model**: [`ItemCustomization.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/ItemCustomization.php)  
**Deskripsi**: Data kustomisasi yang terikat permanen ke sebuah OrderItem. Dibuat saat checkout.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `order_item_id` | bigint (FK → order_items) | Referensi ke OrderItem |
| `base_color` | string | Warna dasar (hex), default `-` |
| `uploaded_image` | string | Path gambar upload, nullable |
| `offset_x` | string | Posisi X gambar, default `-` |
| `offset_y` | string | Posisi Y gambar, default `-` |
| `scale` | string | Skala gambar, default `-` |
| `rotation` | string | Rotasi gambar (derajat), default `-` |
| `repeat` | boolean | Pola berulang, default `false` |
| `text_content` | string | Teks kustom, default `-` |
| `font_size` | string | Ukuran font, default `-` |
| `text_color` | string | Warna teks (hex), default `-` |
| `effect` | string | Efek finishing (`matte`/`glossy`) |
| `effect_price` | decimal(12,2) | Biaya efek finishing |

> **Catatan**: Kustomisasi hanya dibuat jika terdapat data bermakna (memiliki warna, gambar, teks, atau efek). Truck tidak mendukung kustomisasi.

---

### 2.10 Payment

**Tabel**: `payments`  
**Model**: [`Payment.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Payment.php)  
**Deskripsi**: Menyimpan data pembayaran bank transfer untuk setiap Order.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `order_id` | bigint (FK → orders) | Referensi ke Order |
| `method` | string | Metode bayar (`bank_transfer`) |
| `bank_destination` | string | Bank tujuan |
| `amount` | decimal(12,2) | Jumlah yang dibayar |
| `status` | string | Status bayar (`pending`, `confirmed`, `failed`, `refunded`) |
| `proof_image` | string | Path bukti transfer, nullable |
| `bank_name` | string | Nama bank pengirim |
| `account_name` | string | Nama pemilik rekening pengirim |
| `paid_at` | datetime | Waktu bayar, nullable |
| `confirmed_at` | datetime | Waktu konfirmasi admin, nullable |

---

### 2.11 Production

**Tabel**: `productions`  
**Model**: [`Production.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Production.php)  
**Deskripsi**: Pelacakan status produksi per item pesanan.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `order_id` | bigint (FK → orders) | Referensi ke Order |
| `order_item_id` | bigint (FK → order_items) | Referensi ke OrderItem |
| `status` | enum | Status produksi (lihat di bawah) |
| `assigned_to` | bigint (FK → users, nullable) | Petugas produksi |
| `notes` | text | Catatan produksi, nullable |
| `started_at` | datetime | Waktu mulai produksi, nullable |
| `completed_at` | datetime | Waktu selesai produksi, nullable |

**State Machine — Status Produksi**:

```
queued → printing → drying → assembly → quality_check → done
                                            ↓
                                         rejected
```

| Status | Label (ID) | Warna |
|--------|------------|-------|
| `queued` | Antrian | gray |
| `printing` | Printing | warning |
| `drying` | Pengeringan | info |
| `assembly` | Perakitan | primary |
| `quality_check` | Quality Check | info |
| `done` | Selesai | success |
| `rejected` | Ditolak | danger |

---

### 2.12 Showcase

**Tabel**: `showcases`  
**Model**: [`Showcase.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Showcase.php)  
**Deskripsi**: Galeri showcase/portfolio desain skateboard.

| Atribut | Tipe | Keterangan |
|---------|------|------------|
| `id` | bigint (PK) | Auto-increment |
| `user_id` | bigint (FK → users) | Pembuat showcase |
| `title` | string | Judul showcase |
| `image` | string | Path gambar |
| `description` | text | Deskripsi |
| `likes` | integer | Jumlah like |
| `is_featured` | boolean | Ditampilkan sebagai featured |
| `is_approved` | boolean | Disetujui admin untuk tampil |

**Scope**: `approved()`, `featured()`

---

### 2.13 Customization (Legacy — Session-Based)

**Tabel**: Sudah di-drop dari database (migrasi guest checkout).  
**Model**: [`Customization.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Customization.php)  
**Deskripsi**: Model lama untuk kustomisasi berbasis user. Sekarang data kustomisasi disimpan di **session** selama proses belanja, lalu dipersistensi ke `item_customizations` saat checkout.

---

### 2.14 Cart / CartItem (Legacy — Session-Based)

**Tabel**: Sudah di-drop dari database (migrasi guest checkout).  
**Model**: [`Cart.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/Cart.php), [`CartItem.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Models/CartItem.php)  
**Deskripsi**: Model lama untuk keranjang berbasis database. Sekarang keranjang sepenuhnya menggunakan **session** Laravel.

---

## 3. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        enum role
    }

    customers {
        bigint id PK
        string name
        string email
        string password
        string phone
        text address
        string shipping_zone
    }

    decks {
        bigint id PK
        string name
        string sku
        decimal price
        integer stock
        boolean is_active
    }

    wheels {
        bigint id PK
        string name
        string sku
        decimal price
        integer stock
        boolean is_active
    }

    trucks {
        bigint id PK
        string name
        string sku
        string type
        decimal price
        integer stock
        boolean is_active
    }

    griptapes {
        bigint id PK
        string name
        string sku
        decimal price
        integer stock
        boolean is_active
    }

    orders {
        bigint id PK
        bigint customer_id FK
        string order_number
        string customer_name
        string customer_email
        enum status
        decimal total
        string bank_destination
        enum payment_status
    }

    order_items {
        bigint id PK
        bigint order_id FK
        string product_type
        bigint product_id
        integer quantity
        decimal total_price
    }

    item_customizations {
        bigint id PK
        bigint order_item_id FK
        string base_color
        string effect
        decimal effect_price
    }

    payments {
        bigint id PK
        bigint order_id FK
        decimal amount
        string status
        string proof_image
    }

    productions {
        bigint id PK
        bigint order_id FK
        bigint order_item_id FK
        enum status
        bigint assigned_to FK
    }

    showcases {
        bigint id PK
        bigint user_id FK
        string title
        string image
        boolean is_approved
    }

    orders ||--o{ order_items : "has many"
    orders ||--o{ payments : "has many"
    order_items ||--o| item_customizations : "has one"
    orders ||--o{ productions : "has many"
    order_items ||--o{ productions : "has many"
    users ||--o{ productions : "assigned to"
    users ||--o{ showcases : "created by"
    customers ||--o{ orders : "places"
```

> **Catatan**: `order_items.product_type` + `order_items.product_id` membentuk **polymorphic relation** ke tabel `decks`, `wheels`, `trucks`, atau `griptapes`.

---

## 4. Proses Bisnis Utama

### 4.1 Alur Belanja Pelanggan (Hybrid Checkout)

```mermaid
flowchart TD
    A["Landing Page /"] --> B{"Pilih Komponen"}
    A --> Login["Login / Register /account/login"]
    Login --> B
    
    B --> C["Deck Selection"]
    B --> D["Wheel Selection"]
    B --> E["Truck Selection"]
    B --> F["Griptape Selection"]

    C --> G["Kustomisasi Deck<br/>(warna, gambar, teks, efek)"]
    D --> H["Kustomisasi Wheel<br/>(warna, gambar, teks, efek)"]
    E --> I["Detail Truck<br/>(standard/hollow/titanium)"]
    F --> J["Kustomisasi Griptape<br/>(warna, gambar, teks, efek)"]

    G --> K["Add to Cart (Session)"]
    H --> K
    I --> K
    J --> K

    K --> L["Halaman Keranjang /cart"]
    L --> M{"Apakah Login?"}
    
    M -->|Ya| N_Cust["Data Pelanggan Terisi Otomatis (Auto-fill)"]
    M -->|Tidak| N_Guest["Isi Data Pelanggan Manual"]
    
    N_Cust --> O["Checkout /checkout"]
    N_Guest --> O
    
    O --> P["Konfirmasi Pesanan<br/>/order/{orderNumber}/confirmation"]
    P --> Q["Upload Bukti Transfer"]
    Q --> R["Menunggu Konfirmasi Admin"]
    
    P -->|Jika Login| S["Lihat Riwayat Pesanan di Dashboard /account/orders"]
```

#### Detail Proses:

1. **Browsing Produk**: Pelanggan mengunjungi landing page dan memilih kategori komponen.
2. **Seleksi Produk**: Pelanggan memilih varian/ukuran produk dari halaman selection.
3. **Kustomisasi** (Deck, Wheel, Griptape):
   - Pilih warna dasar (base color)
   - Upload gambar custom (dengan pengaturan offset, scale, rotation, repeat)
   - Tambahkan teks kustom (content, font size, text color)
   - Pilih efek finishing (matte/glossy) — efek glossy menambah biaya
4. **Add to Cart**: Data produk + kustomisasi disimpan ke **session Laravel**.
5. **Keranjang**: Pelanggan dapat mengubah kuantitas (1–10) atau menghapus item.
6. **Checkout**: Pelanggan mengisi nama, email, telepon, alamat, zona kirim, dan memilih bank tujuan.
7. **Konfirmasi**: Sistem menampilkan nomor pesanan, detail bank, dan form upload bukti transfer.
8. **Upload Bukti**: Pelanggan mengunggah foto bukti transfer (JPG/PNG, maks 2MB).

---

### 4.2 Alur Pengelolaan Pesanan (Admin)

```mermaid
flowchart TD
    A["Pesanan Masuk<br/>(status: pending)"] --> B["Admin Verifikasi<br/>Bukti Pembayaran"]
    B --> C{"Bukti Valid?"}
    C -->|Ya| D["Konfirmasi Pembayaran<br/>(status: confirmed)"]
    C -->|Tidak| E["Tolak / Minta Ulang"]
    D --> F["Masuk Produksi<br/>(status: in_production)"]
    F --> G["Quality Check<br/>(status: quality_check)"]
    G --> H{"Lolos QC?"}
    H -->|Ya| I["Packing<br/>(status: packing)"]
    H -->|Tidak| J["Rejected / Ulang"]
    I --> K["Dikirim<br/>(status: shipped)"]
    K --> L["Selesai<br/>(status: delivered)"]
```

---

### 4.3 Alur Produksi per Item

```mermaid
flowchart LR
    A["Queued<br/>(Antrian)"] --> B["Printing"]
    B --> C["Drying<br/>(Pengeringan)"]
    C --> D["Assembly<br/>(Perakitan)"]
    D --> E["Quality Check"]
    E -->|Lolos| F["Done<br/>(Selesai)"]
    E -->|Gagal| G["Rejected<br/>(Ditolak)"]
```

---

### 4.4 Proses Checkout (Detail Teknis)

**Controller**: [`CheckoutController.php`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Http/Controllers/CheckoutController.php)

Seluruh proses checkout berjalan dalam **database transaction**:

1. **Validasi input** — nama, email, telepon, alamat, zona, bank.
2. **Identifikasi Akun** — Periksa apakah pelanggan sedang login menggunakan guard `customer`, jika ya, asosiasikan `customer_id` pada pesanan.
3. **Kalkulasi total**:
   - `subtotal = Σ (unit_price + effect_price) × quantity`
   - `shipping_cost = Rp 25.000` (flat rate)
   - `total = subtotal + shipping_cost`
4. **Buat Order** — simpan data pesanan bersama `customer_id` (jika login), generate `order_number` format `DL-YYYYMMDD-XXXX`.
5. **Buat OrderItem** — satu per item di keranjang, termasuk snapshot `customization_data`.
6. **Buat ItemCustomization** — hanya jika ada data kustomisasi bermakna (skip untuk truck).
7. **Buat Payment** — record pembayaran awal dengan status `pending`.
8. **Bersihkan session cart**.
9. **Redirect** ke halaman konfirmasi pesanan.

---

## 5. Peta Routing

### 5.1 Route Publik (Guest)

| Method | URI | Controller | Nama | Deskripsi |
|--------|-----|-----------|------|-----------|
| GET | `/` | `HomeController@index` | `home` | Landing page |
| GET | `/deck-selection` | `DeckController@selection` | `deck.selection` | Pilih varian deck |
| GET | `/decks` | `DeckController@customize` | `deck.customize` | Kustomisasi deck |
| POST | `/deck/add-to-cart` | `DeckController@storeCustomization` | `deck.addToCart` | Simpan ke keranjang |
| GET | `/wheels-selection` | `WheelController@selection` | `wheel.selection` | Pilih varian wheel |
| GET | `/wheels` | `WheelController@customize` | `wheel.customize` | Kustomisasi wheel |
| POST | `/wheel/add-to-cart` | `WheelController@addToCart` | `wheel.addToCart` | Simpan ke keranjang |
| POST | `/wheel/customize/add` | `WheelController@storeCustomization` | `wheel.storeCustomization` | Simpan kustomisasi |
| GET | `/trucks-selection` | `TruckController@selection` | `truck.selection` | Pilih tipe truck |
| GET | `/standard` | `TruckController@detail` | `truck.standard` | Detail truck standard |
| GET | `/hollow` | `TruckController@detail` | `truck.hollow` | Detail truck hollow |
| GET | `/titanium` | `TruckController@detail` | `truck.titanium` | Detail truck titanium |
| POST | `/truck/add-to-cart` | `TruckController@addToCart` | `truck.addToCart` | Simpan ke keranjang |
| GET | `/griptape-selection` | `GriptapeController@selection` | `griptape.selection` | Pilih varian griptape |
| GET | `/griptape` | `GriptapeController@customize` | `griptape.customize` | Kustomisasi griptape |
| POST | `/griptape/add-to-cart` | `GriptapeController@addToCart` | `griptape.addToCart` | Simpan ke keranjang |
| POST | `/griptape/customize/add` | `GriptapeController@storeCustomization` | `griptape.storeCustomization` | Simpan kustomisasi |
| GET | `/cart` | `CartController@index` | `cart.index` | Halaman keranjang |
| PATCH | `/cart/{index}` | `CartController@updateQuantity` | `cart.update` | Update jumlah item |
| DELETE | `/cart/{index}` | `CartController@remove` | `cart.remove` | Hapus item |
| POST | `/checkout` | `CheckoutController@process` | `checkout.process` | Proses checkout |
| GET | `/order/{no}/confirmation` | `OrderController@confirmation` | `order.confirmation` | Konfirmasi pesanan |
| POST | `/order/{no}/upload-proof` | `OrderController@uploadProof` | `order.uploadProof` | Upload bukti bayar |
| GET | `/order/{no}/status` | `OrderController@status` | `order.status` | Cek status pesanan |
| GET | `/showcase` | Closure | `showcase` | Galeri showcase |

### 5.2 Route Admin (Filament)

| URI | Resource | Deskripsi |
|-----|----------|-----------|
| `/admin` | Dashboard | Dashboard statistik (widgets) |
| `/admin/decks` | Decks Resource | CRUD Deck |
| `/admin/wheels` | Wheels Resource | CRUD Wheel |
| `/admin/trucks` | Trucks Resource | CRUD Truck |
| `/admin/griptapes` | Griptapes Resource | CRUD Griptape |
| `/admin/orders` | Orders Resource | Manajemen pesanan |
| `/admin/productions` | Productions Resource | Manajemen produksi |

**Widgets**:
- [`StatsOverviewWidget`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Filament/Widgets/StatsOverviewWidget.php) — statistik ringkasan (pesanan, pendapatan, dll.)
- [`RecentOrdersWidget`](file:///d:/DESKTOP/DeckLab/Web_decklab/app/Filament/Widgets/RecentOrdersWidget.php) — daftar pesanan terbaru

### 5.3 Route Akun Pelanggan (Customer)

| Method | URI | Controller / Action | Nama | Deskripsi |
|--------|-----|---------------------|------|-----------|
| GET | `/account/login` | `CustomerAuthController@showLoginForm` | `customer.login` | Halaman login pelanggan |
| POST | `/account/login` | `CustomerAuthController@login` | — | Proses login pelanggan |
| GET | `/account/register` | `CustomerAuthController@showRegisterForm` | `customer.register` | Halaman register pelanggan |
| POST | `/account/register` | `CustomerAuthController@register` | — | Proses registrasi pelanggan |
| POST | `/account/logout` | `CustomerAuthController@logout` | `customer.logout` | Logout pelanggan |
| GET | `/account/orders` | `CustomerAccountController@orders` | `customer.orders` | Dashboard riwayat pesanan |
| GET | `/account/profile` | `CustomerAccountController@profile` | `customer.profile` | Halaman edit profil |
| PUT | `/account/profile` | `CustomerAccountController@updateProfile` | `customer.profile.update` | Simpan pembaruan profil |

---

## 6. Struktur Data Keranjang (Session)

Keranjang disimpan di session Laravel dengan key `cart`, berupa array item:

```json
[
  {
    "product_type": "deck",
    "product_id": 1,
    "quantity": 1,
    "unit_price": 450000,
    "customization": {
      "color": "#ff5500",
      "uploaded_image": "customizations/abc123.png",
      "image_settings": {
        "offsetX": 10,
        "offsetY": 20,
        "scale": 0.85,
        "rotation": 45,
        "repeat": false
      },
      "text_content": "SKATE OR DIE",
      "font_size": 48,
      "text_color": "#ffffff",
      "effect": "glossy",
      "effect_price": 25000
    }
  },
  {
    "product_type": "truck",
    "product_id": 2,
    "quantity": 1,
    "unit_price": 350000,
    "customization": null
  }
]
```

---

## 7. Komponen Kustomisasi

### Fitur Kustomisasi per Produk

| Fitur | Deck | Wheel | Griptape | Truck |
|-------|:----:|:-----:|:--------:|:-----:|
| Pilih warna dasar | ✅ | ✅ | ✅ | ❌ |
| Upload gambar | ✅ | ✅ | ✅ | ❌ |
| Transform gambar (offset/scale/rotation) | ✅ | ✅ | ✅ | ❌ |
| Pola repeat | ✅ | ✅ | ✅ | ❌ |
| Tambah teks kustom | ✅ | ✅ | ✅ | ❌ |
| Efek finishing (matte/glossy) | ✅ | ✅ | ✅ | ❌ |

### Pricing Efek

| Efek | Biaya Tambahan |
|------|---------------|
| Matte | Rp 0 (default) |
| Glossy | Bervariasi (sesuai konfigurasi `effect_price`) |

---

## 8. Arsitektur Sistem

```mermaid
graph TB
    subgraph "Frontend (Blade + TailwindCSS)"
        LP["Landing Page"]
        SEL["Selection Pages"]
        CUST["Customization Pages<br/>(Canvas Preview)"]
        CART["Cart Page"]
        CO["Checkout / Confirmation"]
        SC["Showcase Gallery"]
        CUST_AUTH["Customer Auth<br/>(Login/Register)"]
        CUST_ACC["Customer Dashboard<br/>(Orders/Profile)"]
    end

    subgraph "Backend (Laravel 11)"
        CTRL["Controllers"]
        SESSION["Session Store<br/>(Cart Data)"]
        MODELS["Eloquent Models"]
        STORAGE["File Storage<br/>(images, proofs)"]
    end

    subgraph "Admin (Filament 3)"
        DASH["Dashboard Widgets"]
        RES["Resource CRUD<br/>(Decks, Wheels, Trucks,<br/>Griptapes, Orders, Productions)"]
    end

    subgraph "Database (SQLite)"
        DB[(SQLite Database)]
    end

    LP --> SEL --> CUST --> CART --> CO
    LP --> SC
    LP --> CUST_AUTH
    CUST_AUTH --> CUST_ACC
    CO -->|Jika Login| CUST_ACC

    CUST --> SESSION
    CART --> SESSION
    CO --> CTRL --> MODELS --> DB
    CTRL --> STORAGE
    CUST_AUTH --> CTRL
    CUST_ACC --> CTRL

    DASH --> MODELS
    RES --> MODELS
```

---

## 9. Halaman / Views

| View | Path | Deskripsi |
|------|------|-----------|
| Landing | `landing.blade.php` | Homepage utama dengan statistik produk |
| Decks | `decks.blade.php` | Seleksi & kustomisasi deck |
| Showcase | `showcase.blade.php` | Galeri showcase desain |
| Welcome | `welcome.blade.php` | Redirect/fallback |
| Cart | `layouts/cart.blade.php` | Halaman keranjang & checkout |
| Confirmation | `orders/confirmation.blade.php` | Konfirmasi pesanan & upload bukti |
| Login | `customer/login.blade.php` | Halaman login pelanggan |
| Register | `customer/register.blade.php` | Halaman register pelanggan |
| Orders Dashboard | `customer/orders.blade.php` | Halaman dashboard riwayat pesanan |
| Profile | `customer/profile.blade.php` | Halaman edit informasi profil |

**Layouts**: `layouts/app.blade.php` — layout utama  
**Components**: `components/whatsapp-button.blade.php` — tombol WhatsApp floating

---

## 10. Aturan Bisnis Kunci

1. **Hybrid Checkout**: Pelanggan dapat berbelanja dan melakukan checkout sebagai tamu (Guest Checkout) ATAU login terlebih dahulu menggunakan akun pelanggan (Customer Checkout) untuk menikmati auto-fill data serta pelacakan pesanan secara real-time.
2. **Session Cart**: Keranjang berbasis session, hilang jika session expired.
3. **Flat Shipping**: Biaya kirim Rp 25.000 untuk semua zona.
4. **Manual Payment**: Pembayaran via bank transfer manual (Mandiri/BCA/BRI), lalu pelanggan upload bukti transfer.
5. **Order Number Format**: `DL-YYYYMMDD-XXXX` — auto-increment per hari.
6. **Kustomisasi Opsional**: Semua fitur kustomisasi opsional. Truck tidak mendukung kustomisasi.
7. **Kuantitas**: Minimal 1, maksimal 10 per item.
8. **Upload Bukti**: Format JPG/JPEG/PNG, maksimal 2MB.
9. **Multi-Authentication (Separated Guards)**: Autentikasi Admin terpisah dari Pelanggan. Admin menggunakan guard default `web` (mengakses `/admin`), sedangkan Pelanggan menggunakan guard `customer` (mengakses `/account/*`).
10. **Produk Aktif**: Hanya produk dengan `is_active = true` yang ditampilkan di frontend.

---

## 11. Teknologi & Dependensi

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Backend Framework | Laravel | 11.x |
| Admin Panel | Filament | 3.x |
| Database | SQLite | — |
| Frontend Styling | TailwindCSS | via Vite |
| Build Tool | Vite | — |
| Package Manager | Composer + NPM | — |
| Authentication | Laravel Breeze (partial) | — |

---

## 12. File & Direktori Penting

```
Web_decklab/
├── app/
│   ├── Models/              ← 14 model Eloquent
│   ├── Http/Controllers/    ← 10 controller + Auth/
│   ├── Filament/
│   │   ├── Resources/       ← 6 resource (CRUD admin)
│   │   ├── Widgets/         ← 2 widget dashboard
│   │   └── Pages/           ← Halaman admin kustom
│   └── View/                ← View components
├── database/
│   ├── migrations/          ← 18 migrasi
│   └── database.sqlite      ← Database aktif
├── resources/views/         ← Blade templates
├── routes/web.php           ← Definisi routing
├── docs/                    ← Dokumentasi teknis
└── public/                  ← Aset publik
```
