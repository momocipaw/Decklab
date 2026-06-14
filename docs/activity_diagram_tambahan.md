# Activity Diagram – Sistem DeckLab
## Modul: Registrasi & Login · Keranjang & Checkout · Proses Produksi

---

## 1. Activity Diagram — Registrasi & Login Customer

Diagram ini menggambarkan alur autentikasi pelanggan pada sistem DeckLab, mencakup proses registrasi akun baru, login, dan logout. Sistem menggunakan guard khusus `customer` yang terpisah dari guard administrator Filament.

```mermaid
flowchart TD
    Start([MULAI]) --> PILIH

    subgraph CUSTOMER ["Customer"]
        PILIH{Pilih Aksi}
        REG_FORM[Buka halaman Register\nIsi formulir:\nNama, Email, Password,\nKonfirmasi Password, No. HP]
        REG_SUBMIT[Klik Daftar]
        LOGIN_FORM[Buka halaman Login\nIsi Email dan Password\nCentang Remember Me opsional]
        LOGIN_SUBMIT[Klik Masuk]
        LOGOUT_BTN[Klik Logout]
        SUDAH_LOGIN[Menggunakan fitur akun:\nLihat riwayat order\nUpload showcase sebagai member]
    end

    subgraph SISTEM ["Sistem — Laravel"]
        REG_VAL{Validasi registrasi:\nNama required\nEmail unik di tabel customers\nPassword min 8 + confirmed\nNo. HP nullable}
        REG_ERROR[Tampilkan pesan galat\ndi formulir registrasi]
        REG_SAVE["Customer::create([\n  name, email,\n  password: bcrypt,\n  phone\n])"]
        AUTO_LOGIN["Auth::guard('customer')->login(customer)"]
        REG_REDIRECT[Redirect ke halaman utama\nFlash: 'Akun berhasil dibuat!']

        LOGIN_VAL{Validasi login:\nEmail required\nPassword required}
        LOGIN_ERROR[Tampilkan pesan galat\ndi formulir login]
        AUTH_ATTEMPT["Auth::guard('customer')\n->attempt(credentials, remember)"]
        AUTH_CHECK{Kredensial\ncocok?}
        SESSION_REGEN["session()->regenerate()\nBuat session token baru\nuntuk keamanan"]
        LOGIN_REDIRECT[Redirect ke halaman tujuan\natau halaman utama\nFlash: 'Selamat datang kembali!']
        AUTH_FAIL[Kembalikan error:\nEmail atau password salah]

        LOGOUT_PROC["Auth::guard('customer')->logout()\nsession()->invalidate()\nsession()->regenerateToken()"]
        LOGOUT_REDIRECT[Redirect ke halaman utama\nFlash: 'Anda telah keluar']
    end

    PILIH -->|Register| REG_FORM --> REG_SUBMIT --> REG_VAL
    REG_VAL -->|Tidak valid| REG_ERROR --> REG_FORM
    REG_VAL -->|Valid| REG_SAVE --> AUTO_LOGIN --> REG_REDIRECT

    PILIH -->|Login| LOGIN_FORM --> LOGIN_SUBMIT --> LOGIN_VAL
    LOGIN_VAL -->|Tidak valid| LOGIN_ERROR --> LOGIN_FORM
    LOGIN_VAL -->|Valid| AUTH_ATTEMPT --> AUTH_CHECK
    AUTH_CHECK -->|Ya| SESSION_REGEN --> LOGIN_REDIRECT --> SUDAH_LOGIN
    AUTH_CHECK -->|Tidak| AUTH_FAIL --> LOGIN_FORM

    SUDAH_LOGIN --> LOGOUT_BTN --> LOGOUT_PROC --> LOGOUT_REDIRECT --> End([SELESAI])
```

---

## 2. Activity Diagram — Keranjang & Checkout

Diagram ini menggambarkan alur lengkap dari pemilihan produk oleh pelanggan, kustomisasi, penambahan ke keranjang, proses checkout, hingga unggah bukti pembayaran. Keranjang disimpan dalam sesi (*session*) browser, bukan di *database*, sehingga dapat digunakan oleh tamu sekalipun.

```mermaid
flowchart TD
    Start([MULAI]) --> BROWSE

    subgraph CUSTOMER ["Customer / Guest"]
        BROWSE[Menjelajahi produk:\nDeck, Wheel, Truck, Griptape]
        KUSTOM{Ingin\nkustomisasi?}
        KUSTOM_FORM[Atur kustomisasi produk:\nWarna dasar, Upload gambar,\nPosisi & skala, Teks,\nEfek finishing matte/glossy/chrome]
        ADD_CART[Klik Tambah ke Keranjang]
        VIEW_CART[Buka halaman Cart\nReview item, harga, kustomisasi]
        EDIT_CART{Edit\nkeranjang?}
        UPDATE_QTY[Update jumlah item\nmin 1 maks 10]
        REMOVE_ITEM[Hapus item dari keranjang]
        FILL_CHECKOUT[Isi formulir checkout:\nNama, Email, No. HP,\nAlamat pengiriman,\nZona pengiriman,\nBank tujuan Mandiri/BCA/BRI,\nCatatan pengiriman opsional]
        SUBMIT_CHECKOUT[Klik Proses Pesanan]
        LIHAT_KONFIRMASI[Halaman konfirmasi:\nLihat nomor order\nLihat info rekening bank]
        TRANSFER[Melakukan transfer bank\nsesuai total tagihan]
        UPLOAD_BUKTI[Upload bukti transfer:\nFoto struk, Nama bank, Nama pengirim]
        TUNGGU[Menunggu konfirmasi admin]
    end

    subgraph SISTEM ["Sistem — Laravel"]
        PREVIEW[Tampilkan preview\nkustomisasi real-time]
        SESSION_ADD["session('cart')[] = {\n  product_type, product_id,\n  unit_price, quantity,\n  customization: { color, image,\n    effect, effect_price }\n}"]
        CART_LOAD["Resolve product dari session\nHitung subtotal + ongkir Rp25.000\nHitung grand total"]
        SESSION_UPDATE["Update session cart\nRe-index array setelah hapus"]
        CHECKOUT_VAL{Validasi checkout:\ncustomer_name, customer_email,\ncustomer_phone, shipping_address,\nshipping_zone, bank_destination}
        CHECKOUT_ERROR[Tampilkan pesan galat\ndi formulir checkout]
        DB_TRANS["DB::transaction():\n1. Order::create([\n     order_number: DL-YYYYMMDD-XXXX,\n     status: pending,\n     payment_status: unpaid\n   ])\n2. foreach cart → OrderItem::create()\n3. Jika ada kustomisasi →\n   ItemCustomization::create()\n4. Payment::create([\n     status: pending,\n     amount: total\n   ])\n5. session()->forget('cart')"]
        REDIRECT_CONF["Redirect ke /order/confirmation/{order_number}\nsession('last_order_number')"]
        UPLOAD_VAL{Validasi bukti:\nImage, mimes jpg/png,\nmaks 2MB, sender_bank,\nsender_name required}
        UPLOAD_ERROR[Tampilkan pesan galat]
        SAVE_PROOF["Simpan foto ke storage/payment-proofs/\nPayment::update([\n  proof_image, bank_name,\n  account_name, paid_at: now()\n])\nOrder::update([\n  payment_status: paid\n])"]
        NOTIF_ADMIN[Flash: Bukti diunggah!\nMenunggu konfirmasi admin]
    end

    BROWSE --> KUSTOM
    KUSTOM -->|Ya| KUSTOM_FORM --> PREVIEW --> ADD_CART
    KUSTOM -->|Tidak| ADD_CART
    ADD_CART --> SESSION_ADD --> VIEW_CART
    VIEW_CART --> CART_LOAD --> EDIT_CART
    EDIT_CART -->|Update qty| UPDATE_QTY --> SESSION_UPDATE --> VIEW_CART
    EDIT_CART -->|Hapus item| REMOVE_ITEM --> SESSION_UPDATE --> VIEW_CART
    EDIT_CART -->|Lanjut checkout| FILL_CHECKOUT

    FILL_CHECKOUT --> SUBMIT_CHECKOUT --> CHECKOUT_VAL
    CHECKOUT_VAL -->|Tidak valid| CHECKOUT_ERROR --> FILL_CHECKOUT
    CHECKOUT_VAL -->|Valid| DB_TRANS --> REDIRECT_CONF --> LIHAT_KONFIRMASI

    LIHAT_KONFIRMASI --> TRANSFER --> UPLOAD_BUKTI --> UPLOAD_VAL
    UPLOAD_VAL -->|Tidak valid| UPLOAD_ERROR --> UPLOAD_BUKTI
    UPLOAD_VAL -->|Valid| SAVE_PROOF --> NOTIF_ADMIN --> TUNGGU --> End([SELESAI])
```

---

## 3. Activity Diagram — Proses Produksi

Diagram ini menggambarkan alur kerja produksi setelah pesanan dikonfirmasi pembayarannya oleh administrator. Proses produksi mencakup tahap *printing*, pengeringan (*drying*), perakitan (*assembly*), *quality check*, hingga pengiriman ke pelanggan. Administrator dapat memantau dan memperbarui setiap tahap melalui panel Filament.

```mermaid
flowchart TD
    Start([MULAI]) --> CEK_PAYMENT

    subgraph ADMIN ["Administrator"]
        CEK_PAYMENT[Cek tabel Order di Filament\nFilter: payment_status = paid]
        CEK_BUKTI[Buka detail order\nVerifikasi foto bukti transfer]
        KEPUTUSAN{Pembayaran\nvalid?}
        TOLAK_PAYMENT[Tandai order:\npayment_status = failed\nHubungi customer]
        KONFIRMASI_PAYMENT["Update Order:\n  status: confirmed\n  payment_status: paid\nUpdate Payment:\n  status: confirmed\n  confirmed_at: now()"]
        BUAT_PRODUKSI["Production::create([\n  order_id, order_item_id,\n  status: queued,\n  assigned_to: user_id\n])"]
        ASSIGN[Assign tugas ke\ntim produksi]

        STEP1["Update Production:\n  status: printing\n  started_at: now()\nUpdate Order:\n  status: in_production"]
        STEP2["Update Production:\n  status: drying"]
        STEP3["Update Production:\n  status: assembly"]
        QC_CHECK{Lolos\nQuality Check?}
        QC_PASS["Update Production:\n  status: quality_check\nUpdate Order:\n  status: quality_check"]
        QC_FAIL["Update Production:\n  status: rejected\nUlangi dari tahap printing"]
        PACKING["Update Production:\n  status: done\n  completed_at: now()\nUpdate Order:\n  status: packing"]
        KIRIM["Update Order:\n  status: shipped\nMasukkan nomor resi"]
        SELESAI["Update Order:\n  status: delivered"]
    end

    subgraph CUSTOMER ["Customer"]
        CEK_STATUS[Cek status pesanan\ndi halaman order status]
        TERIMA[Menerima paket\nKonfirmasi penerimaan]
    end

    subgraph SISTEM ["Sistem — Laravel / Filament"]
        LOAD_ORDER["Order::where(order_number)\n->with(['items', 'latestPayment'])\n->firstOrFail()\nTampilkan blueprint produksi"]
        STATUS_UPDATE1[Order status: in_production\nTampil di halaman customer]
        STATUS_UPDATE2[Order status: quality_check\nTampil di halaman customer]
        STATUS_UPDATE3[Order status: packing\nTampil di halaman customer]
        STATUS_UPDATE4[Order status: shipped\nTampil di halaman customer]
        STATUS_UPDATE5[Order status: delivered\nTampil di halaman customer]
    end

    CEK_PAYMENT --> CEK_BUKTI --> LOAD_ORDER --> KEPUTUSAN
    KEPUTUSAN -->|Tidak valid| TOLAK_PAYMENT --> End1([SELESAI — Ditolak])
    KEPUTUSAN -->|Valid| KONFIRMASI_PAYMENT --> BUAT_PRODUKSI --> ASSIGN

    ASSIGN --> STEP1 --> STATUS_UPDATE1
    STATUS_UPDATE1 -.->|Customer melihat| CEK_STATUS
    STEP1 --> STEP2 --> STEP3 --> QC_CHECK

    QC_CHECK -->|Gagal| QC_FAIL --> STEP1
    QC_CHECK -->|Lolos| QC_PASS --> STATUS_UPDATE2 --> PACKING --> STATUS_UPDATE3

    PACKING --> KIRIM --> STATUS_UPDATE4
    STATUS_UPDATE4 -.->|Customer melihat| CEK_STATUS
    STATUS_UPDATE4 --> SELESAI --> STATUS_UPDATE5

    STATUS_UPDATE5 -.->|Customer melihat| CEK_STATUS
    CEK_STATUS --> TERIMA --> End2([SELESAI])
```

---

*DeckLab © 2026 · Activity Diagram — Registrasi & Login, Keranjang & Checkout, Proses Produksi*
