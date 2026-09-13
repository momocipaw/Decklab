# ERD & Class Diagram — Sistem DeckLab
> **Proyek**: DeckLab Web — Platform E-Commerce Skateboard Custom (Laravel 11)
> **Diperbarui**: Agustus 2026

---

## 1. Entity Relationship Diagram (ERD) — Chain Diagram

```mermaid
erDiagram

    %% ─────────────────────────────────────────────
    %% PENGGUNA & AUTENTIKASI
    %% ─────────────────────────────────────────────

    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string password
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    CUSTOMERS {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        string address
        string shipping_zone
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% MASTER PRODUK
    %% ─────────────────────────────────────────────

    DECKS {
        bigint id PK
        string name
        string sku UK
        decimal size
        decimal price
        int stock
        decimal length
        decimal width
        decimal wheelbase
        decimal nose
        decimal tail
        text description
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    WHEELS {
        bigint id PK
        string name
        string sku UK
        string hardness_type
        int durometer
        decimal price
        int stock
        int grip_level
        int speed_level
        string best_for
        string feel
        text description
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    TRUCKS {
        bigint id PK
        string name
        string sku UK
        string type
        decimal price
        int stock
        text description
        string image
        string brand_image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    GRIPTAPES {
        bigint id PK
        string name
        string sku UK
        decimal price
        int stock
        text description
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% WILAYAH / PENGIRIMAN
    %% ─────────────────────────────────────────────

    PROVINCES {
        bigint id PK
        int rajaongkir_id UK
        string name
        timestamp created_at
        timestamp updated_at
    }

    CITIES {
        bigint id PK
        int rajaongkir_id UK
        bigint province_id FK
        string name
        string type
        string postal_code
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% KUSTOMISASI & KERANJANG
    %% ─────────────────────────────────────────────

    CUSTOMIZATIONS {
        bigint id PK
        bigint user_id FK
        string product_type
        bigint product_id
        string color
        string uploaded_image
        json image_settings
        string text_content
        int font_size
        string text_color
        enum effect
        decimal effect_price
        string preview_image
        timestamp created_at
        timestamp updated_at
    }

    CARTS {
        bigint id PK
        bigint user_id FK
        timestamp created_at
        timestamp updated_at
    }

    CART_ITEMS {
        bigint id PK
        bigint cart_id FK
        string product_type
        bigint product_id
        bigint customization_id FK
        int quantity
        decimal unit_price
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% PESANAN
    %% ─────────────────────────────────────────────

    ORDERS {
        bigint id PK
        string order_number UK
        bigint customer_id FK
        string customer_name
        string customer_email
        string customer_phone
        enum status
        decimal subtotal
        decimal shipping_cost
        decimal total
        string payment_method
        string bank_destination
        string payment_status
        text shipping_address
        string shipping_zone
        text delivery_notes
        timestamp created_at
        timestamp updated_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        string product_type
        bigint product_id
        int quantity
        decimal unit_price
        decimal customization_price
        json customization_data
        decimal total_price
        timestamp created_at
        timestamp updated_at
    }

    ITEM_CUSTOMIZATIONS {
        bigint id PK
        bigint order_item_id FK
        string base_color
        string uploaded_image
        string offset_x
        string offset_y
        string scale
        string rotation
        boolean repeat
        string text_content
        string font_size
        string text_color
        string effect
        decimal effect_price
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% PEMBAYARAN & PRODUKSI
    %% ─────────────────────────────────────────────

    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string method
        string bank_destination
        decimal amount
        enum status
        string proof_image
        string bank_name
        string account_name
        datetime paid_at
        datetime confirmed_at
        timestamp created_at
        timestamp updated_at
    }

    PRODUCTIONS {
        bigint id PK
        bigint order_id FK
        bigint order_item_id FK
        bigint assigned_to FK
        enum status
        text notes
        datetime started_at
        datetime completed_at
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% KOMPLAIN
    %% ─────────────────────────────────────────────

    COMPLAINTS {
        bigint id PK
        bigint customer_id FK
        bigint order_id FK
        string order_number
        string subject
        text message
        enum status
        text admin_notes
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% GALERI / SHOWCASE
    %% ─────────────────────────────────────────────

    SHOWCASES {
        bigint id PK
        bigint user_id FK
        bigint customer_id FK
        string submitted_by
        string title
        string image
        text description
        int likes
        boolean is_featured
        boolean is_approved
        timestamp created_at
        timestamp updated_at
    }

    SHOWCASE_LIKES {
        bigint id PK
        bigint showcase_id FK
        bigint customer_id FK
        timestamp created_at
        timestamp updated_at
    }

    %% ─────────────────────────────────────────────
    %% PEMBELIAN STOK (SUPPLIER)
    %% ─────────────────────────────────────────────

    SUPPLIERS {
        bigint id PK
        string name
        string contact_person
        string phone
        string email
        text address
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    PURCHASES {
        bigint id PK
        string purchase_number UK
        bigint supplier_id FK
        date purchase_date
        decimal total_cost
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }

    PURCHASE_ITEMS {
        bigint id PK
        bigint purchase_id FK
        string product_type
        bigint product_id
        int quantity
        decimal unit_cost
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    %% ═══════════════════════════════════════════════
    %% CHAIN — ALUR PENGGUNA & KUSTOMISASI
    %% ═══════════════════════════════════════════════
    USERS ||--o{ CUSTOMIZATIONS : "membuat"
    USERS ||--o{ CARTS         : "memiliki"
    USERS ||--o{ SHOWCASES     : "mengupload"
    USERS ||--o{ PRODUCTIONS   : "ditugaskan ke"

    %% ═══════════════════════════════════════════════
    %% CHAIN — ALUR PELANGGAN
    %% ═══════════════════════════════════════════════
    CUSTOMERS ||--o{ ORDERS        : "melakukan"
    CUSTOMERS ||--o{ SHOWCASES     : "mengirim"
    CUSTOMERS ||--o{ COMPLAINTS    : "mengajukan"
    CUSTOMERS ||--o{ SHOWCASE_LIKES: "menyukai"

    %% ═══════════════════════════════════════════════
    %% CHAIN — WILAYAH
    %% ═══════════════════════════════════════════════
    PROVINCES ||--o{ CITIES : "memiliki"

    %% ═══════════════════════════════════════════════
    %% CHAIN — KERANJANG → PEMESANAN
    %% ═══════════════════════════════════════════════
    CARTS      ||--o{ CART_ITEMS        : "berisi"
    CART_ITEMS }o--o| CUSTOMIZATIONS    : "memakai"

    %% ═══════════════════════════════════════════════
    %% CHAIN — PESANAN → ITEM → KUSTOMISASI
    %% ═══════════════════════════════════════════════
    ORDERS      ||--o{ ORDER_ITEMS         : "memiliki"
    ORDERS      ||--o{ PAYMENTS            : "dibayar dengan"
    ORDERS      ||--o{ PRODUCTIONS         : "diproduksi via"
    ORDERS      ||--o{ COMPLAINTS          : "terkait"

    ORDER_ITEMS ||--o| ITEM_CUSTOMIZATIONS : "dikustomisasi"
    ORDER_ITEMS ||--o{ PRODUCTIONS         : "diproduksi"

    %% ═══════════════════════════════════════════════
    %% CHAIN — SHOWCASE LIKES
    %% ═══════════════════════════════════════════════
    SHOWCASES ||--o{ SHOWCASE_LIKES : "disukai"

    %% ═══════════════════════════════════════════════
    %% CHAIN — PEMBELIAN STOK
    %% ═══════════════════════════════════════════════
    SUPPLIERS ||--o{ PURCHASES      : "dipasok oleh"
    PURCHASES ||--o{ PURCHASE_ITEMS : "berisi"
```

---

## 2. Class Diagram

```mermaid
classDiagram
    direction TB

    class User {
        +bigint id
        +string name
        +string email
        +string role
        +string password
        +canAccessPanel(Panel panel) bool
        +isAdmin() bool
        +customizations() HasMany
        +carts() HasMany
        +showcases() HasMany
        +productions() HasMany
    }

    class Customer {
        +bigint id
        +string name
        +string email
        +string password
        +string phone
        +string address
        +string shipping_zone
        +orders() HasMany
        +showcases() HasMany
        +complaints() HasMany
        +showcaseLikes() HasMany
    }

    class Deck {
        +bigint id
        +string name
        +string sku
        +decimal size
        +decimal price
        +int stock
        +decimal length
        +decimal width
        +decimal wheelbase
        +decimal nose
        +decimal tail
        +text description
        +string image
        +boolean is_active
        +scopeActive(query) Builder
        +getFormattedPriceAttribute() string
    }

    class Wheel {
        +bigint id
        +string name
        +string sku
        +string hardness_type
        +int durometer
        +decimal price
        +int stock
        +int grip_level
        +int speed_level
        +string best_for
        +string feel
        +text description
        +string image
        +boolean is_active
        +scopeActive(query) Builder
        +getFormattedPriceAttribute() string
    }

    class Truck {
        +bigint id
        +string name
        +string sku
        +string type
        +decimal price
        +int stock
        +text description
        +string image
        +string brand_image
        +boolean is_active
        +scopeActive(query) Builder
        +getFormattedPriceAttribute() string
    }

    class Griptape {
        +bigint id
        +string name
        +string sku
        +decimal price
        +int stock
        +text description
        +string image
        +boolean is_active
        +scopeActive(query) Builder
        +getFormattedPriceAttribute() string
    }

    class Province {
        +bigint id
        +int rajaongkir_id
        +string name
        +cities() HasMany
    }

    class City {
        +bigint id
        +int rajaongkir_id
        +bigint province_id
        +string name
        +string type
        +string postal_code
        +province() BelongsTo
    }

    class Customization {
        +bigint id
        +bigint user_id
        +string product_type
        +bigint product_id
        +string color
        +string uploaded_image
        +json image_settings
        +string text_content
        +int font_size
        +string text_color
        +string effect
        +decimal effect_price
        +string preview_image
        +user() BelongsTo
        +getProductAttribute() Model
        +getTotalCustomizationPriceAttribute() float
    }

    class Cart {
        +bigint id
        +bigint user_id
        +user() BelongsTo
        +items() HasMany
        +getSubtotalAttribute() float
        +getTotalItemsAttribute() int
    }

    class CartItem {
        +bigint id
        +bigint cart_id
        +string product_type
        +bigint product_id
        +bigint customization_id
        +int quantity
        +decimal unit_price
        +cart() BelongsTo
        +customization() BelongsTo
        +getProductAttribute() Model
        +getProductNameAttribute() string
        +getTotalPriceAttribute() float
    }

    class Order {
        +bigint id
        +string order_number
        +bigint customer_id
        +string customer_name
        +string customer_email
        +string customer_phone
        +string status
        +decimal subtotal
        +decimal shipping_cost
        +decimal total
        +string payment_method
        +string bank_destination
        +string payment_status
        +text shipping_address
        +string shipping_zone
        +text delivery_notes
        +generateOrderNumber()$ string
        +getFormattedTotalAttribute() string
        +getStatusLabelAttribute() string
        +getStatusColorAttribute() string
        +getBankInfoAttribute() array
        +customer() BelongsTo
        +items() HasMany
        +payments() HasMany
        +latestPayment() HasOne
        +complaints() HasMany
    }

    class OrderItem {
        +bigint id
        +bigint order_id
        +string product_type
        +bigint product_id
        +int quantity
        +decimal unit_price
        +decimal customization_price
        +json customization_data
        +decimal total_price
        +order() BelongsTo
        +customization() HasOne
        +getProductAttribute() Model
        +getProductNameAttribute() string
    }

    class ItemCustomization {
        +bigint id
        +bigint order_item_id
        +string base_color
        +string uploaded_image
        +string offset_x
        +string offset_y
        +string scale
        +string rotation
        +boolean repeat
        +string text_content
        +string font_size
        +string text_color
        +string effect
        +decimal effect_price
        +orderItem() BelongsTo
    }

    class Payment {
        +bigint id
        +bigint order_id
        +string method
        +string bank_destination
        +decimal amount
        +string status
        +string proof_image
        +string bank_name
        +string account_name
        +datetime paid_at
        +datetime confirmed_at
        +order() BelongsTo
        +getStatusLabelAttribute() string
    }

    class Production {
        +bigint id
        +bigint order_id
        +bigint order_item_id
        +bigint assigned_to
        +string status
        +text notes
        +datetime started_at
        +datetime completed_at
        +order() BelongsTo
        +orderItem() BelongsTo
        +assignedUser() BelongsTo
        +getStatusLabelAttribute() string
        +getStatusColorAttribute() string
    }

    class Complaint {
        +bigint id
        +bigint customer_id
        +bigint order_id
        +string order_number
        +string subject
        +text message
        +string status
        +text admin_notes
        +customer() BelongsTo
        +order() BelongsTo
    }

    class Showcase {
        +bigint id
        +bigint user_id
        +bigint customer_id
        +string submitted_by
        +string title
        +string image
        +text description
        +int likes
        +boolean is_featured
        +boolean is_approved
        +user() BelongsTo
        +customer() BelongsTo
        +likes() HasMany
        +getUploaderNameAttribute() string
        +scopeApproved(query) Builder
        +scopePending(query) Builder
        +scopeFeatured(query) Builder
    }

    class ShowcaseLike {
        +bigint id
        +bigint showcase_id
        +bigint customer_id
        +showcase() BelongsTo
        +customer() BelongsTo
    }

    class Supplier {
        +bigint id
        +string name
        +string contact_person
        +string phone
        +string email
        +text address
        +boolean is_active
        +purchases() HasMany
    }

    class Purchase {
        +bigint id
        +string purchase_number
        +bigint supplier_id
        +date purchase_date
        +decimal total_cost
        +string status
        +text notes
        +supplier() BelongsTo
        +items() HasMany
    }

    class PurchaseItem {
        +bigint id
        +bigint purchase_id
        +string product_type
        +bigint product_id
        +int quantity
        +decimal unit_cost
        +decimal subtotal
        +purchase() BelongsTo
        +getProductAttribute() Model
    }

    %% ── Relasi User & Customer ──
    User      "1" --> "0..*" Customization : membuat
    User      "1" --> "0..*" Cart          : memiliki
    User      "1" --> "0..*" Showcase      : mengupload
    User      "1" --> "0..*" Production    : ditugaskan

    Customer  "1" --> "0..*" Order         : melakukan
    Customer  "1" --> "0..*" Showcase      : mengirim
    Customer  "1" --> "0..*" Complaint     : mengajukan
    Customer  "1" --> "0..*" ShowcaseLike  : menyukai

    %% ── Relasi Wilayah ──
    Province  "1" --> "0..*" City          : memiliki

    %% ── Relasi Keranjang ──
    Cart      "1" --> "0..*" CartItem      : berisi
    CartItem  "0..*" --> "0..1" Customization : memakai

    %% ── Relasi Pesanan ──
    Order     "1" --> "0..*" OrderItem     : memiliki
    Order     "1" --> "0..*" Payment       : dibayar dengan
    Order     "1" --> "0..*" Production    : diproduksi
    Order     "1" --> "0..*" Complaint     : terkait

    OrderItem "1" --> "0..1" ItemCustomization : dikustomisasi
    OrderItem "0..*" --> "0..*" Production     : diproduksi

    %% ── Relasi Showcase ──
    Showcase  "1" --> "0..*" ShowcaseLike  : disukai

    %% ── Relasi Pembelian Stok ──
    Supplier  "1" --> "0..*" Purchase      : memasok
    Purchase  "1" --> "0..*" PurchaseItem  : berisi
```

---

## 3. Deskripsi Entitas

| Entitas | Deskripsi | Relasi Utama |
|---|---|---|
| **User** | Admin sistem yang mengelola platform melalui panel Filament | Membuat Customization, memiliki Cart, mengupload Showcase, ditugaskan di Production |
| **Customer** | Pelanggan terdaftar yang melakukan pembelian di platform | Melakukan Order, mengajukan Complaint, mengirim Showcase, menyukai Showcase |
| **Deck** | Produk papan skateboard dengan atribut fisik (ukuran, panjang, lebar) | Digunakan di CartItem/OrderItem/PurchaseItem (via product_type) |
| **Wheel** | Produk roda skateboard dengan spesifikasi kekerasan dan grip | Digunakan di CartItem/OrderItem/PurchaseItem (via product_type) |
| **Truck** | Produk truck/axle skateboard | Digunakan di CartItem/OrderItem/PurchaseItem (via product_type) |
| **Griptape** | Produk grip tape untuk papan skateboard | Digunakan di CartItem/OrderItem/PurchaseItem (via product_type) |
| **Province** | Data provinsi dari RajaOngkir untuk kalkulasi ongkir | Memiliki banyak City |
| **City** | Data kota/kabupaten dari RajaOngkir | Milik Province |
| **Customization** | Konfigurasi kustomisasi produk yang dibuat oleh pengguna (warna, gambar, teks, efek) | Milik User, digunakan oleh CartItem |
| **Cart** | Keranjang belanja sesi aktif milik User | Milik User, berisi CartItem |
| **CartItem** | Baris produk di dalam keranjang belanja | Milik Cart, opsional pakai Customization |
| **Order** | Pesanan yang telah dikonfirmasi oleh Customer | Milik Customer, memiliki OrderItem, Payment, Production, Complaint |
| **OrderItem** | Baris item dalam satu pesanan (snapshot harga) | Milik Order, punya ItemCustomization, terkait Production |
| **ItemCustomization** | Detail kustomisasi visual yang melekat pada OrderItem | Milik OrderItem (1:1) |
| **Payment** | Bukti dan data pembayaran untuk suatu Order | Milik Order |
| **Production** | Rekam proses produksi per item pesanan | Terkait Order, OrderItem, dan User (penanggung jawab) |
| **Complaint** | Pengaduan pelanggan terkait pesanan | Milik Customer, terkait Order (opsional) |
| **Showcase** | Galeri karya skateboard yang dikirim Customer atau diupload Admin | Milik Customer atau User |
| **ShowcaseLike** | Data like/suka pelanggan terhadap showcase | Milik Showcase dan Customer |
| **Supplier** | Data pemasok bahan baku atau komponen skateboard | Memiliki banyak Purchase |
| **Purchase** | Transaksi pembelian stok dari supplier | Milik Supplier, berisi PurchaseItem |
| **PurchaseItem** | Baris item produk dalam satu pembelian stok | Milik Purchase, menunjuk produk via polymorphic |

---

## 4. Status Enum

### Order.status
`pending` → `confirmed` → `in_production` → `quality_check` → `packing` → `shipped` → `delivered` / `cancelled`

### Payment.status
`pending` → `confirmed` / `failed` / `refunded`

### Production.status
`queued` → `printing` → `drying` → `assembly` → `quality_check` → `done` / `rejected`

### Purchase.status
`pending` → `received` / `cancelled`

### Complaint.status
`open` → `in_review` → `resolved` / `closed`

### Customization.effect / ItemCustomization.effect
`matte` | `glossy`

---

> [!NOTE]
> Produk (Deck, Wheel, Truck, Griptape) dihubungkan ke CartItem, OrderItem, dan PurchaseItem menggunakan **polymorphic-style** via kolom `product_type` (string) + `product_id` (FK logis), bukan Laravel polymorphic resmi. Relasi tersebut tidak digambar sebagai FK langsung di ERD, melainkan diselesaikan secara kode di accessor `getProductAttribute()`.

> [!TIP]
> Province dan City adalah tabel referensi statis yang diisi dari API RajaOngkir. Mereka tidak berelasi langsung ke Orders/Customers lewat FK, melainkan digunakan sebagai lookup untuk validasi zona pengiriman dan kalkulasi ongkos kirim.
