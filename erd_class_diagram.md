# ERD & Class Diagram — Sistem DeckLab
> **Proyek**: DeckLab Web — Platform E-Commerce Skateboard Custom (Laravel 11)
> **Dibuat**: Juni 2026

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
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
        string email
        string password
        string phone
        string address
        string shipping_zone
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    DECKS {
        bigint id PK
        string name
        string sku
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
        string sku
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
        string sku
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
        string sku
        decimal price
        int stock
        text description
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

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

    ORDERS {
        bigint id PK
        string order_number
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
        timestamp created_at
        timestamp updated_at
    }

    %% Relasi
    USERS ||--o{ CUSTOMIZATIONS : "membuat"
    USERS ||--o{ CARTS : "memiliki"
    USERS ||--o{ SHOWCASES : "mengupload"
    USERS ||--o{ PRODUCTIONS : "ditugaskan"

    CUSTOMERS ||--o{ ORDERS : "melakukan"
    CUSTOMERS ||--o{ SHOWCASES : "mengirim"

    CARTS ||--o{ CART_ITEMS : "berisi"
    CART_ITEMS }o--|| CUSTOMIZATIONS : "menggunakan"

    ORDERS ||--o{ ORDER_ITEMS : "memiliki"
    ORDERS ||--o{ PAYMENTS : "dibayar dengan"
    ORDERS ||--o{ PRODUCTIONS : "diproduksi"

    ORDER_ITEMS ||--o| ITEM_CUSTOMIZATIONS : "dikustomisasi"
    ORDER_ITEMS ||--o{ PRODUCTIONS : "diproduksi"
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
        +getUploaderNameAttribute() string
        +scopeApproved(query) Builder
        +scopePending(query) Builder
        +scopeFeatured(query) Builder
    }

    %% Relasi antar kelas
    User "1" --> "0..*" Customization : membuat
    User "1" --> "0..*" Cart : memiliki
    User "1" --> "0..*" Showcase : mengupload
    User "1" --> "0..*" Production : ditugaskan

    Customer "1" --> "0..*" Order : melakukan
    Customer "1" --> "0..*" Showcase : mengirim

    Cart "1" --> "0..*" CartItem : berisi
    CartItem "0..*" --> "0..1" Customization : menggunakan

    Order "1" --> "0..*" OrderItem : memiliki
    Order "1" --> "0..*" Payment : dibayar dengan
    Order "1" --> "0..*" Production : diproduksi

    OrderItem "1" --> "0..1" ItemCustomization : dikustomisasi
    OrderItem "0..*" --> "0..*" Production : diproduksi
```

---

## 3. Deskripsi Entitas

| Entitas | Deskripsi | Relasi Utama |
|---|---|---|
| **User** | Admin sistem yang mengelola platform melalui panel Filament | Membuat Customization, memiliki Cart, mengupload Showcase, ditugaskan di Production |
| **Customer** | Pelanggan terdaftar yang melakukan pembelian di platform | Melakukan banyak Order, mengirim Showcase |
| **Deck** | Produk papan skateboard dengan atribut fisik (ukuran, panjang, lebar) | Digunakan di CartItem/OrderItem (via product_type) |
| **Wheel** | Produk roda skateboard dengan spesifikasi kekerasan dan grip | Digunakan di CartItem/OrderItem (via product_type) |
| **Truck** | Produk truck/axle skateboard | Digunakan di CartItem/OrderItem (via product_type) |
| **Griptape** | Produk grip tape untuk papan skateboard | Digunakan di CartItem/OrderItem (via product_type) |
| **Customization** | Konfigurasi kustomisasi produk yang dibuat oleh pengguna (warna, gambar, teks, efek) | Milik User, digunakan oleh CartItem |
| **Cart** | Keranjang belanja sesi aktif milik User | Milik User, berisi CartItem |
| **CartItem** | Baris produk di dalam keranjang belanja | Milik Cart, opsional pakai Customization |
| **Order** | Pesanan yang telah dikonfirmasi oleh Customer | Milik Customer, memiliki OrderItem, Payment, Production |
| **OrderItem** | Baris item dalam satu pesanan (snapshot harga) | Milik Order, punya ItemCustomization, terkait Production |
| **ItemCustomization** | Detail kustomisasi visual yang melekat pada OrderItem | Milik OrderItem (1:1) |
| **Payment** | Bukti dan data pembayaran untuk suatu Order | Milik Order |
| **Production** | Rekam proses produksi per item pesanan | Terkait Order, OrderItem, dan User (penanggung jawab) |
| **Showcase** | Galeri karya skateboard yang dikirim Customer atau diupload Admin | Milik Customer atau User |

---

## 4. Status Enum

### Order.status
`pending` → `confirmed` → `in_production` → `quality_check` → `packing` → `shipped` → `delivered` / `cancelled`

### Payment.status
`pending` → `confirmed` / `failed` / `refunded`

### Production.status
`queued` → `printing` → `drying` → `assembly` → `quality_check` → `done` / `rejected`

### Customization.effect / ItemCustomization.effect
`matte` | `glossy`

---

> [!NOTE]
> Produk (Deck, Wheel, Truck, Griptape) dihubungkan ke CartItem dan OrderItem menggunakan **polymorphic-style** via kolom `product_type` (string) + `product_id` (FK logis), bukan Laravel polymorphic resmi. Relasi tersebut tidak digambar sebagai FK langsung di ERD, melainkan diselesaikan secara kode di accessor `getProductAttribute()`.
