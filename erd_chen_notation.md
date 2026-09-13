# ERD DeckLab — Chen Notation (PlantUML)

> **Proyek**: DeckLab Web — Platform E-Commerce Skateboard Custom (Laravel 11)
> **Notasi**: Chen ERD (Entitas = Kotak, Relasi = Berlian ♦, Atribut = Oval)
> **Render**: [PlantUML Online](https://www.plantuml.com/plantuml/uml/) · VS Code extension · IntelliJ PlantUML Plugin

---

## Cara Render

1. **Online** → Pergi ke https://www.plantuml.com/plantuml/uml/ → paste kode di bawah
2. **VS Code** → Install extension **PlantUML** (jdon.plantuml) → buka file `.puml` → tekan `Alt+D`
3. **Simpan sebagai file** → Buat file `erd_decklab.puml` lalu paste kode di bawah

---

## Kode PlantUML — ERD Chen Notation

```plantuml
@startdot
digraph ERD_DeckLab {

  // ============================================================
  //  GRAPH SETTINGS
  // ============================================================
  graph [
    label     = "ERD DeckLab — Platform E-Commerce Skateboard Custom"
    labelloc  = t
    fontsize  = 20
    fontname  = "Arial Bold"
    rankdir   = TB
    splines   = true
    nodesep   = 0.6
    ranksep   = 1.2
    bgcolor   = "#F0F4FF"
    pad       = 0.8
    compound  = true
  ]

  node [fontname="Arial" fontsize=10 style=filled]
  edge [fontname="Arial" fontsize=9 color="#4B5563" penwidth=1.4]

  // ============================================================
  //  CLUSTER: PENGGUNA (Biru)
  // ============================================================
  subgraph cluster_users {
    label     = "👤 Pengguna"
    style     = filled
    fillcolor = "#EFF6FF"
    color     = "#2563EB"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    // Entities
    Users [
      shape=box style="filled,rounded"
      fillcolor="#2563EB" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="USERS\n(Admin)" width=1.8 height=0.75
    ]
    Customers [
      shape=box style="filled,rounded"
      fillcolor="#1D4ED8" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="CUSTOMERS" width=1.8 height=0.75
    ]

    // Users attributes
    u_id    [shape=ellipse fillcolor="#DBEAFE" label=<<u>id</u>> fontsize=9]
    u_name  [shape=ellipse fillcolor="#DBEAFE" label="name" fontsize=9]
    u_email [shape=ellipse fillcolor="#DBEAFE" label="email" fontsize=9]
    u_role  [shape=ellipse fillcolor="#DBEAFE" label="role" fontsize=9]

    // Customers attributes
    c_id      [shape=ellipse fillcolor="#BFDBFE" label=<<u>id</u>> fontsize=9]
    c_name    [shape=ellipse fillcolor="#BFDBFE" label="name" fontsize=9]
    c_email   [shape=ellipse fillcolor="#BFDBFE" label="email" fontsize=9]
    c_phone   [shape=ellipse fillcolor="#BFDBFE" label="phone" fontsize=9]
    c_address [shape=ellipse fillcolor="#BFDBFE" label="address" fontsize=9]
    c_zone    [shape=ellipse fillcolor="#BFDBFE" label="shipping_zone" fontsize=9]
  }

  // Sambung atribut Users
  Users -- u_id   [style=solid]
  Users -- u_name [style=solid]
  Users -- u_email [style=solid]
  Users -- u_role [style=solid]

  // Sambung atribut Customers
  Customers -- c_id      [style=solid]
  Customers -- c_name    [style=solid]
  Customers -- c_email   [style=solid]
  Customers -- c_phone   [style=solid]
  Customers -- c_address [style=solid]
  Customers -- c_zone    [style=solid]


  // ============================================================
  //  CLUSTER: PRODUK (Oranye)
  // ============================================================
  subgraph cluster_products {
    label     = "🛹 Produk"
    style     = filled
    fillcolor = "#FFFBEB"
    color     = "#D97706"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Decks [
      shape=box style="filled,rounded"
      fillcolor="#D97706" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="DECKS" width=1.4 height=0.75
    ]
    Wheels [
      shape=box style="filled,rounded"
      fillcolor="#B45309" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="WHEELS" width=1.4 height=0.75
    ]
    Trucks [
      shape=box style="filled,rounded"
      fillcolor="#D97706" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="TRUCKS" width=1.4 height=0.75
    ]
    Griptapes [
      shape=box style="filled,rounded"
      fillcolor="#B45309" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="GRIPTAPES" width=1.5 height=0.75
    ]

    // Decks attributes
    dk_id    [shape=ellipse fillcolor="#FEF3C7" label=<<u>id</u>> fontsize=9]
    dk_sku   [shape=ellipse fillcolor="#FEF3C7" label="sku" fontsize=9]
    dk_name  [shape=ellipse fillcolor="#FEF3C7" label="name" fontsize=9]
    dk_price [shape=ellipse fillcolor="#FEF3C7" label="price" fontsize=9]
    dk_stock [shape=ellipse fillcolor="#FEF3C7" label="stock" fontsize=9]
    dk_size  [shape=ellipse fillcolor="#FEF3C7" label="size (inch)" fontsize=9]

    // Wheels attributes
    wh_id       [shape=ellipse fillcolor="#FDE68A" label=<<u>id</u>> fontsize=9]
    wh_sku      [shape=ellipse fillcolor="#FDE68A" label="sku" fontsize=9]
    wh_name     [shape=ellipse fillcolor="#FDE68A" label="name" fontsize=9]
    wh_price    [shape=ellipse fillcolor="#FDE68A" label="price" fontsize=9]
    wh_stock    [shape=ellipse fillcolor="#FDE68A" label="stock" fontsize=9]
    wh_hardness [shape=ellipse fillcolor="#FDE68A" label="hardness_type" fontsize=9]
  }

  // Sambung atribut Decks
  Decks -- dk_id    [style=solid]
  Decks -- dk_sku   [style=solid]
  Decks -- dk_name  [style=solid]
  Decks -- dk_price [style=solid]
  Decks -- dk_stock [style=solid]
  Decks -- dk_size  [style=solid]

  // Sambung atribut Wheels
  Wheels -- wh_id       [style=solid]
  Wheels -- wh_sku      [style=solid]
  Wheels -- wh_name     [style=solid]
  Wheels -- wh_price    [style=solid]
  Wheels -- wh_stock    [style=solid]
  Wheels -- wh_hardness [style=solid]


  // ============================================================
  //  CLUSTER: KERANJANG & KUSTOMISASI (Ungu)
  // ============================================================
  subgraph cluster_cart {
    label     = "🛒 Keranjang & Kustomisasi"
    style     = filled
    fillcolor = "#F5F3FF"
    color     = "#7C3AED"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Carts [
      shape=box style="filled,rounded"
      fillcolor="#7C3AED" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="CARTS" width=1.4 height=0.75
    ]
    CartItems [
      shape=box style="filled,rounded"
      fillcolor="#6D28D9" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="CART_ITEMS" width=1.6 height=0.75
    ]
    Customizations [
      shape=box style="filled,rounded"
      fillcolor="#5B21B6" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="CUSTOMIZATIONS" width=1.9 height=0.75
    ]

    // CartItems attributes
    ci_id       [shape=ellipse fillcolor="#EDE9FE" label=<<u>id</u>> fontsize=9]
    ci_qty      [shape=ellipse fillcolor="#EDE9FE" label="quantity" fontsize=9]
    ci_price    [shape=ellipse fillcolor="#EDE9FE" label="unit_price" fontsize=9]
    ci_ptype    [shape=ellipse fillcolor="#EDE9FE" label="product_type" fontsize=9]

    // Customizations attributes
    cu_id      [shape=ellipse fillcolor="#DDD6FE" label=<<u>id</u>> fontsize=9]
    cu_color   [shape=ellipse fillcolor="#DDD6FE" label="color" fontsize=9]
    cu_effect  [shape=ellipse fillcolor="#DDD6FE" label="effect" fontsize=9]
    cu_img     [shape=ellipse fillcolor="#DDD6FE" label="uploaded_image" fontsize=9]
    cu_text    [shape=ellipse fillcolor="#DDD6FE" label="text_content" fontsize=9]
    cu_price   [shape=ellipse fillcolor="#DDD6FE" label="effect_price" fontsize=9]
  }

  CartItems -- ci_id    [style=solid]
  CartItems -- ci_qty   [style=solid]
  CartItems -- ci_price [style=solid]
  CartItems -- ci_ptype [style=solid]

  Customizations -- cu_id     [style=solid]
  Customizations -- cu_color  [style=solid]
  Customizations -- cu_effect [style=solid]
  Customizations -- cu_img    [style=solid]
  Customizations -- cu_text   [style=solid]
  Customizations -- cu_price  [style=solid]


  // ============================================================
  //  CLUSTER: PESANAN (Hijau)
  // ============================================================
  subgraph cluster_orders {
    label     = "📦 Pesanan"
    style     = filled
    fillcolor = "#ECFDF5"
    color     = "#059669"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Orders [
      shape=box style="filled,rounded"
      fillcolor="#059669" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="ORDERS" width=1.6 height=0.75
    ]
    OrderItems [
      shape=box style="filled,rounded"
      fillcolor="#047857" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="ORDER_ITEMS" width=1.8 height=0.75
    ]
    ItemCustomizations [
      shape=box style="filled,rounded"
      fillcolor="#065F46" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="ITEM_\nCUSTOMIZATIONS" width=1.9 height=0.9
    ]

    // Orders attributes
    o_id      [shape=ellipse fillcolor="#D1FAE5" label=<<u>id</u>> fontsize=9]
    o_number  [shape=ellipse fillcolor="#D1FAE5" label="order_number" fontsize=9]
    o_status  [shape=ellipse fillcolor="#D1FAE5" label="status" fontsize=9]
    o_subtotal[shape=ellipse fillcolor="#D1FAE5" label="subtotal" fontsize=9]
    o_ship    [shape=ellipse fillcolor="#D1FAE5" label="shipping_cost" fontsize=9]
    o_total   [shape=ellipse fillcolor="#D1FAE5" label="total" fontsize=9]

    // OrderItems attributes
    oi_id     [shape=ellipse fillcolor="#A7F3D0" label=<<u>id</u>> fontsize=9]
    oi_qty    [shape=ellipse fillcolor="#A7F3D0" label="quantity" fontsize=9]
    oi_price  [shape=ellipse fillcolor="#A7F3D0" label="unit_price" fontsize=9]
    oi_total  [shape=ellipse fillcolor="#A7F3D0" label="total_price" fontsize=9]
    oi_ptype  [shape=ellipse fillcolor="#A7F3D0" label="product_type" fontsize=9]

    // ItemCustomizations attributes
    ic_id     [shape=ellipse fillcolor="#6EE7B7" label=<<u>id</u>> fontsize=9]
    ic_color  [shape=ellipse fillcolor="#6EE7B7" label="base_color" fontsize=9]
    ic_effect [shape=ellipse fillcolor="#6EE7B7" label="effect" fontsize=9]
    ic_text   [shape=ellipse fillcolor="#6EE7B7" label="text_content" fontsize=9]
  }

  Orders -- o_id       [style=solid]
  Orders -- o_number   [style=solid]
  Orders -- o_status   [style=solid]
  Orders -- o_subtotal [style=solid]
  Orders -- o_ship     [style=solid]
  Orders -- o_total    [style=solid]

  OrderItems -- oi_id    [style=solid]
  OrderItems -- oi_qty   [style=solid]
  OrderItems -- oi_price [style=solid]
  OrderItems -- oi_total [style=solid]
  OrderItems -- oi_ptype [style=solid]

  ItemCustomizations -- ic_id     [style=solid]
  ItemCustomizations -- ic_color  [style=solid]
  ItemCustomizations -- ic_effect [style=solid]
  ItemCustomizations -- ic_text   [style=solid]


  // ============================================================
  //  CLUSTER: TRANSAKSI — PEMBAYARAN & PRODUKSI (Pink & Ungu)
  // ============================================================
  subgraph cluster_transaction {
    label     = "💳 Transaksi & Produksi"
    style     = filled
    fillcolor = "#FDF2F8"
    color     = "#DB2777"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Payments [
      shape=box style="filled,rounded"
      fillcolor="#DB2777" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="PAYMENTS" width=1.6 height=0.75
    ]
    Productions [
      shape=box style="filled,rounded"
      fillcolor="#9333EA" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="PRODUCTIONS" width=1.7 height=0.75
    ]

    // Payments attributes
    py_id     [shape=ellipse fillcolor="#FCE7F3" label=<<u>id</u>> fontsize=9]
    py_method [shape=ellipse fillcolor="#FCE7F3" label="method" fontsize=9]
    py_amount [shape=ellipse fillcolor="#FCE7F3" label="amount" fontsize=9]
    py_status [shape=ellipse fillcolor="#FCE7F3" label="status" fontsize=9]
    py_proof  [shape=ellipse fillcolor="#FCE7F3" label="proof_image" fontsize=9]
    py_paid   [shape=ellipse fillcolor="#FCE7F3" label="paid_at" fontsize=9]

    // Productions attributes
    pr_id      [shape=ellipse fillcolor="#F3E8FF" label=<<u>id</u>> fontsize=9]
    pr_status  [shape=ellipse fillcolor="#F3E8FF" label="status" fontsize=9]
    pr_started [shape=ellipse fillcolor="#F3E8FF" label="started_at" fontsize=9]
    pr_done    [shape=ellipse fillcolor="#F3E8FF" label="completed_at" fontsize=9]
    pr_notes   [shape=ellipse fillcolor="#F3E8FF" label="notes" fontsize=9]
  }

  Payments -- py_id     [style=solid]
  Payments -- py_method [style=solid]
  Payments -- py_amount [style=solid]
  Payments -- py_status [style=solid]
  Payments -- py_proof  [style=solid]
  Payments -- py_paid   [style=solid]

  Productions -- pr_id      [style=solid]
  Productions -- pr_status  [style=solid]
  Productions -- pr_started [style=solid]
  Productions -- pr_done    [style=solid]
  Productions -- pr_notes   [style=solid]


  // ============================================================
  //  CLUSTER: SHOWCASE & KOMPLAIN (Teal & Merah)
  // ============================================================
  subgraph cluster_showcase {
    label     = "🖼️ Showcase"
    style     = filled
    fillcolor = "#F0FDFA"
    color     = "#0D9488"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Showcases [
      shape=box style="filled,rounded"
      fillcolor="#0D9488" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="SHOWCASES" width=1.6 height=0.75
    ]
    ShowcaseLikes [
      shape=box style="filled,rounded"
      fillcolor="#0F766E" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="SHOWCASE_LIKES" width=1.9 height=0.75
    ]

    sh_id     [shape=ellipse fillcolor="#CCFBF1" label=<<u>id</u>> fontsize=9]
    sh_title  [shape=ellipse fillcolor="#CCFBF1" label="title" fontsize=9]
    sh_likes  [shape=ellipse fillcolor="#CCFBF1" label="likes" fontsize=9]
    sh_feat   [shape=ellipse fillcolor="#CCFBF1" label="is_featured" fontsize=9]
    sh_appr   [shape=ellipse fillcolor="#CCFBF1" label="is_approved" fontsize=9]
  }

  Showcases -- sh_id    [style=solid]
  Showcases -- sh_title [style=solid]
  Showcases -- sh_likes [style=solid]
  Showcases -- sh_feat  [style=solid]
  Showcases -- sh_appr  [style=solid]

  subgraph cluster_complaint {
    label     = "📢 Komplain"
    style     = filled
    fillcolor = "#FFF1F2"
    color     = "#DC2626"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Complaints [
      shape=box style="filled,rounded"
      fillcolor="#DC2626" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="COMPLAINTS" width=1.6 height=0.75
    ]

    cp_id      [shape=ellipse fillcolor="#FEE2E2" label=<<u>id</u>> fontsize=9]
    cp_subject [shape=ellipse fillcolor="#FEE2E2" label="subject" fontsize=9]
    cp_msg     [shape=ellipse fillcolor="#FEE2E2" label="message" fontsize=9]
    cp_status  [shape=ellipse fillcolor="#FEE2E2" label="status" fontsize=9]
    cp_notes   [shape=ellipse fillcolor="#FEE2E2" label="admin_notes" fontsize=9]
  }

  Complaints -- cp_id      [style=solid]
  Complaints -- cp_subject [style=solid]
  Complaints -- cp_msg     [style=solid]
  Complaints -- cp_status  [style=solid]
  Complaints -- cp_notes   [style=solid]


  // ============================================================
  //  CLUSTER: WILAYAH (Indigo)
  // ============================================================
  subgraph cluster_region {
    label     = "🗺️ Wilayah (RajaOngkir)"
    style     = filled
    fillcolor = "#EEF2FF"
    color     = "#4F46E5"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Provinces [
      shape=box style="filled,rounded"
      fillcolor="#4F46E5" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="PROVINCES" width=1.6 height=0.75
    ]
    Cities [
      shape=box style="filled,rounded"
      fillcolor="#3730A3" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="CITIES" width=1.4 height=0.75
    ]

    pv_id       [shape=ellipse fillcolor="#E0E7FF" label=<<u>id</u>> fontsize=9]
    pv_rajaid   [shape=ellipse fillcolor="#E0E7FF" label="rajaongkir_id" fontsize=9]
    pv_name     [shape=ellipse fillcolor="#E0E7FF" label="name" fontsize=9]

    ct_id       [shape=ellipse fillcolor="#C7D2FE" label=<<u>id</u>> fontsize=9]
    ct_name     [shape=ellipse fillcolor="#C7D2FE" label="name" fontsize=9]
    ct_type     [shape=ellipse fillcolor="#C7D2FE" label="type" fontsize=9]
    ct_postal   [shape=ellipse fillcolor="#C7D2FE" label="postal_code" fontsize=9]
  }

  Provinces -- pv_id     [style=solid]
  Provinces -- pv_rajaid [style=solid]
  Provinces -- pv_name   [style=solid]

  Cities -- ct_id     [style=solid]
  Cities -- ct_name   [style=solid]
  Cities -- ct_type   [style=solid]
  Cities -- ct_postal [style=solid]


  // ============================================================
  //  CLUSTER: SUPPLIER & PEMBELIAN STOK (Coklat)
  // ============================================================
  subgraph cluster_supply {
    label     = "🏭 Supplier & Pembelian Stok"
    style     = filled
    fillcolor = "#FEF9EC"
    color     = "#92400E"
    fontsize  = 12
    fontname  = "Arial Bold"
    penwidth  = 2

    Suppliers [
      shape=box style="filled,rounded"
      fillcolor="#92400E" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="SUPPLIERS" width=1.6 height=0.75
    ]
    Purchases [
      shape=box style="filled,rounded"
      fillcolor="#78350F" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="PURCHASES" width=1.6 height=0.75
    ]
    PurchaseItems [
      shape=box style="filled,rounded"
      fillcolor="#92400E" fontcolor=white
      fontsize=13 fontname="Arial Bold"
      label="PURCHASE_ITEMS" width=1.9 height=0.75
    ]

    sp_id      [shape=ellipse fillcolor="#FEF3C7" label=<<u>id</u>> fontsize=9]
    sp_name    [shape=ellipse fillcolor="#FEF3C7" label="name" fontsize=9]
    sp_contact [shape=ellipse fillcolor="#FEF3C7" label="contact_person" fontsize=9]
    sp_phone   [shape=ellipse fillcolor="#FEF3C7" label="phone" fontsize=9]
    sp_active  [shape=ellipse fillcolor="#FEF3C7" label="is_active" fontsize=9]

    pu_id     [shape=ellipse fillcolor="#FDE68A" label=<<u>id</u>> fontsize=9]
    pu_num    [shape=ellipse fillcolor="#FDE68A" label="purchase_number" fontsize=9]
    pu_date   [shape=ellipse fillcolor="#FDE68A" label="purchase_date" fontsize=9]
    pu_total  [shape=ellipse fillcolor="#FDE68A" label="total_cost" fontsize=9]
    pu_status [shape=ellipse fillcolor="#FDE68A" label="status" fontsize=9]

    pi_id     [shape=ellipse fillcolor="#FCD34D" label=<<u>id</u>> fontsize=9]
    pi_ptype  [shape=ellipse fillcolor="#FCD34D" label="product_type" fontsize=9]
    pi_qty    [shape=ellipse fillcolor="#FCD34D" label="quantity" fontsize=9]
    pi_cost   [shape=ellipse fillcolor="#FCD34D" label="unit_cost" fontsize=9]
    pi_sub    [shape=ellipse fillcolor="#FCD34D" label="subtotal" fontsize=9]
  }

  Suppliers -- sp_id      [style=solid]
  Suppliers -- sp_name    [style=solid]
  Suppliers -- sp_contact [style=solid]
  Suppliers -- sp_phone   [style=solid]
  Suppliers -- sp_active  [style=solid]

  Purchases -- pu_id     [style=solid]
  Purchases -- pu_num    [style=solid]
  Purchases -- pu_date   [style=solid]
  Purchases -- pu_total  [style=solid]
  Purchases -- pu_status [style=solid]

  PurchaseItems -- pi_id    [style=solid]
  PurchaseItems -- pi_ptype [style=solid]
  PurchaseItems -- pi_qty   [style=solid]
  PurchaseItems -- pi_cost  [style=solid]
  PurchaseItems -- pi_sub   [style=solid]


  // ============================================================
  //  RELATIONSHIP DIAMONDS ♦
  // ============================================================

  // Styling default untuk semua diamond
  node [shape=diamond style=filled fillcolor="#16A34A" fontcolor=white fontsize=9 fontname="Arial Bold" height=0.65 width=1.2]

  // --- Alur Pengguna ---
  R_user_cart    [label="memiliki"]
  R_user_custom  [label="membuat"]
  R_user_show    [label="mengupload"]
  R_user_prod    [label="ditugaskan"]

  // --- Alur Pelanggan ---
  R_cust_order   [label="melakukan"]
  R_cust_show    [label="mengirim"]
  R_cust_comp    [label="mengajukan"]
  R_cust_like    [label="menyukai"]

  // --- Keranjang ---
  R_cart_item    [label="berisi"]
  R_cartitem_cus [label="memakai"]

  // --- Pesanan ---
  R_order_item   [label="memiliki"]
  R_order_pay    [label="dibayar\ndengan"]
  R_order_prod   [label="diproduksi"]
  R_order_comp   [label="terkait"]
  R_item_icust   [label="dikustomisasi"]
  R_item_prod    [label="diproduksi\nper item"]

  // --- Showcase ---
  R_show_like    [label="disukai"]

  // --- Wilayah ---
  R_prov_city    [label="memiliki"]

  // --- Supplier ---
  R_supp_purch   [label="memasok"]
  R_purch_pitem  [label="berisi"]


  // ============================================================
  //  KONEKSI RELASI (Entity — Diamond — Entity) + Kardinalitas
  // ============================================================

  // ── Users ──────────────────────────────────────────
  Users -- R_user_cart   [label="1" fontsize=11 fontname="Arial Bold"]
  R_user_cart   -- Carts [label="N" fontsize=11 fontname="Arial Bold"]

  Users -- R_user_custom [label="1" fontsize=11 fontname="Arial Bold"]
  R_user_custom -- Customizations [label="N" fontsize=11 fontname="Arial Bold"]

  Users -- R_user_show   [label="1" fontsize=11 fontname="Arial Bold"]
  R_user_show   -- Showcases [label="N" fontsize=11 fontname="Arial Bold"]

  Users -- R_user_prod   [label="1" fontsize=11 fontname="Arial Bold"]
  R_user_prod   -- Productions [label="N" fontsize=11 fontname="Arial Bold"]

  // ── Customers ──────────────────────────────────────
  Customers -- R_cust_order [label="1" fontsize=11 fontname="Arial Bold"]
  R_cust_order  -- Orders [label="N" fontsize=11 fontname="Arial Bold"]

  Customers -- R_cust_show  [label="1" fontsize=11 fontname="Arial Bold"]
  R_cust_show   -- Showcases [label="N" fontsize=11 fontname="Arial Bold"]

  Customers -- R_cust_comp  [label="1" fontsize=11 fontname="Arial Bold"]
  R_cust_comp   -- Complaints [label="N" fontsize=11 fontname="Arial Bold"]

  Customers -- R_cust_like  [label="1" fontsize=11 fontname="Arial Bold"]
  R_cust_like   -- ShowcaseLikes [label="N" fontsize=11 fontname="Arial Bold"]

  // ── Cart ───────────────────────────────────────────
  Carts -- R_cart_item    [label="1" fontsize=11 fontname="Arial Bold"]
  R_cart_item  -- CartItems [label="N" fontsize=11 fontname="Arial Bold"]

  CartItems -- R_cartitem_cus [label="N" fontsize=11 fontname="Arial Bold"]
  R_cartitem_cus -- Customizations [label="0..1" fontsize=10 fontname="Arial Bold"]

  // ── Orders ─────────────────────────────────────────
  Orders -- R_order_item  [label="1" fontsize=11 fontname="Arial Bold"]
  R_order_item -- OrderItems [label="N" fontsize=11 fontname="Arial Bold"]

  Orders -- R_order_pay   [label="1" fontsize=11 fontname="Arial Bold"]
  R_order_pay  -- Payments [label="N" fontsize=11 fontname="Arial Bold"]

  Orders -- R_order_prod  [label="1" fontsize=11 fontname="Arial Bold"]
  R_order_prod -- Productions [label="N" fontsize=11 fontname="Arial Bold"]

  Orders -- R_order_comp  [label="1" fontsize=11 fontname="Arial Bold"]
  R_order_comp -- Complaints [label="N" fontsize=11 fontname="Arial Bold"]

  // ── OrderItems ─────────────────────────────────────
  OrderItems -- R_item_icust [label="1" fontsize=11 fontname="Arial Bold"]
  R_item_icust -- ItemCustomizations [label="0..1" fontsize=10 fontname="Arial Bold"]

  OrderItems -- R_item_prod  [label="1" fontsize=11 fontname="Arial Bold"]
  R_item_prod  -- Productions [label="N" fontsize=11 fontname="Arial Bold"]

  // ── Showcase ───────────────────────────────────────
  Showcases -- R_show_like [label="1" fontsize=11 fontname="Arial Bold"]
  R_show_like -- ShowcaseLikes [label="N" fontsize=11 fontname="Arial Bold"]

  // ── Wilayah ────────────────────────────────────────
  Provinces -- R_prov_city [label="1" fontsize=11 fontname="Arial Bold"]
  R_prov_city -- Cities    [label="N" fontsize=11 fontname="Arial Bold"]

  // ── Supplier & Purchase ────────────────────────────
  Suppliers -- R_supp_purch  [label="1" fontsize=11 fontname="Arial Bold"]
  R_supp_purch  -- Purchases [label="N" fontsize=11 fontname="Arial Bold"]

  Purchases -- R_purch_pitem [label="1" fontsize=11 fontname="Arial Bold"]
  R_purch_pitem -- PurchaseItems [label="N" fontsize=11 fontname="Arial Bold"]

  // ============================================================
  //  LAYOUT RANK HINTS
  // ============================================================
  { rank=source; Users; Customers }
  { rank=same;   Carts; Customizations; Orders }
  { rank=same;   CartItems; OrderItems }
  { rank=same;   Payments; Productions; Complaints }
  { rank=same;   Showcases; ShowcaseLikes }
  { rank=same;   Suppliers; Purchases; PurchaseItems }
  { rank=same;   Provinces; Cities }
  { rank=sink;   ItemCustomizations }

}
@enddot
```

---

## Legenda

| Simbol | Warna | Arti |
|---|---|---|
| 🟦 **Kotak Biru** | `#2563EB` / `#1D4ED8` | Entitas Pengguna (Users, Customers) |
| 🟧 **Kotak Oranye** | `#D97706` / `#B45309` | Entitas Produk (Decks, Wheels, Trucks, Griptapes) |
| 🟪 **Kotak Ungu** | `#7C3AED` / `#5B21B6` | Entitas Keranjang & Kustomisasi |
| 🟩 **Kotak Hijau** | `#059669` / `#047857` | Entitas Pesanan (Orders, OrderItems, ItemCustomizations) |
| 🩷 **Kotak Pink** | `#DB2777` / `#9333EA` | Entitas Transaksi (Payments, Productions) |
| 🩵 **Kotak Teal** | `#0D9488` / `#0F766E` | Entitas Showcase |
| 🟥 **Kotak Merah** | `#DC2626` | Entitas Komplain |
| 🟦 **Kotak Indigo** | `#4F46E5` | Entitas Wilayah (Provinces, Cities) |
| 🟫 **Kotak Coklat** | `#92400E` | Entitas Supplier & Pembelian Stok |
| ♦ **Berlian Hijau** | `#16A34A` | Relasi antar entitas |
| ⬭ **Oval** | Warna muda | Atribut entitas (garis bawah = PK) |

---

## Entitas — Total 22 Tabel

| # | Entitas | Domain | Tabel Database |
|---|---|---|---|
| 1 | USERS | Pengguna | `users` |
| 2 | CUSTOMERS | Pengguna | `customers` |
| 3 | DECKS | Produk | `decks` |
| 4 | WHEELS | Produk | `wheels` |
| 5 | TRUCKS | Produk | `trucks` |
| 6 | GRIPTAPES | Produk | `griptapes` |
| 7 | CARTS | Keranjang | `carts` |
| 8 | CART_ITEMS | Keranjang | `cart_items` |
| 9 | CUSTOMIZATIONS | Kustomisasi | `customizations` |
| 10 | ORDERS | Pesanan | `orders` |
| 11 | ORDER_ITEMS | Pesanan | `order_items` |
| 12 | ITEM_CUSTOMIZATIONS | Pesanan | `item_customizations` |
| 13 | PAYMENTS | Transaksi | `payments` |
| 14 | PRODUCTIONS | Transaksi | `productions` |
| 15 | SHOWCASES | Showcase | `showcases` |
| 16 | SHOWCASE_LIKES | Showcase | `showcase_likes` |
| 17 | COMPLAINTS | Komplain | `complaints` |
| 18 | PROVINCES | Wilayah | `provinces` |
| 19 | CITIES | Wilayah | `cities` |
| 20 | SUPPLIERS | Supplier | `suppliers` |
| 21 | PURCHASES | Pembelian | `purchases` |
| 22 | PURCHASE_ITEMS | Pembelian | `purchase_items` |

> [!NOTE]
> Produk (Deck, Wheel, Truck, Griptape) terhubung ke `cart_items`, `order_items`, dan `purchase_items` via **polymorphic-style** (`product_type` + `product_id`). Karena bukan FK resmi, relasi ini tidak digambar sebagai garis langsung ke tiap entitas produk.
