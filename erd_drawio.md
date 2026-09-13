# ERD DeckLab untuk Draw.io (Chen Notation)

Untuk membuat ERD persis seperti di gambar menggunakan **Draw.io** (atau app.diagrams.net), Anda dapat menggunakan fitur **CSV Import** yang sangat praktis. Fitur ini secara otomatis menggambar kotak, lingkaran, belah ketupat, relasi, dan memberi warna sesuai pengaturan.

---

## 🚀 Cara Import ke Draw.io

1. Buka **[draw.io](https://app.diagrams.net/)** di browser Anda.
2. Buat diagram baru (**Create New Diagram** -> **Blank Diagram**).
3. Pada menu atas, klik **Arrange** > **Insert** > **Advanced** > **CSV...** (atau tombol **`+`** di toolbar > **Advanced** > **CSV...**).
4. **Hapus semua teks default** yang ada di kotak input tersebut.
5. Salin dan tempel (paste) seluruh **Kode CSV** di bawah ini ke dalam kotak input tersebut.
6. Klik tombol **Import**.
7. Draw.io akan otomatis menggambar ERD dengan tata letak otomatis yang rapi! Anda tinggal menggeser posisi elemen jika ingin merapikannya.

---

## 📝 Kode CSV untuk Draw.io

```csv
# label: %name%
# style: %style%
# width: %width%
# height: %height%
# connect: {"from": "refs", "to": "id", "label": "cardinality", "style": "endArrow=none;html=1;fontSize=12;fontStyle=1;labelBackgroundColor=#F0F4FF;"}
# layout: force
# ----
id,name,style,width,height,refs,cardinality
customer,Customer,rounded=0;whiteSpace=wrap;html=1;fillColor=#6699ff;strokeColor=#0059b3;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,,
places_order,places-order,rhombus;whiteSpace=wrap;html=1;fillColor=#dae8fc;strokeColor=#6c8ebf;fontColor=#000000;fontStyle=0;,110,60,customer,1
order,Order,rounded=0;whiteSpace=wrap;html=1;fillColor=#8cd98c;strokeColor=#3b8f3b;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,places_order,N
contains_product,contains-product,rhombus;whiteSpace=wrap;html=1;fillColor=#d5e8d4;strokeColor=#82b366;fontColor=#000000;fontStyle=0;,120,70,order,M
product,Product,rounded=0;whiteSpace=wrap;html=1;fillColor=#ff9933;strokeColor=#cc6600;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,contains_product,N
belongs_to,belongs-to,rhombus;whiteSpace=wrap;html=1;fillColor=#ffe699;strokeColor=#d6b656;fontColor=#000000;fontStyle=0;,100,60,product,N
category,Category,rounded=0;whiteSpace=wrap;html=1;fillColor=#b380ff;strokeColor=#6600cc;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,belongs_to,1
makes_payment,makes-payment,rhombus;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;fontColor=#000000;fontStyle=0;,110,60,order,1
payment,Payment,rounded=0;whiteSpace=wrap;html=1;fillColor=#ff8080;strokeColor=#cc0000;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,makes_payment,1
writes_review,writes-review,rhombus;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;fontStyle=0;,110,60,customer,1
review,Review,rounded=0;whiteSpace=wrap;html=1;fillColor=#33cccc;strokeColor=#008080;fontColor=#ffffff;fontStyle=1;fontSize=14;,120,60,writes_review,N
is_about,is-about,rhombus;whiteSpace=wrap;html=1;fillColor=#dae8fc;strokeColor=#6c8ebf;fontColor=#000000;fontStyle=0;,100,60,review,N
product_review_conn,,,endArrow=none;html=1;,0,0,product,1
is_about_product_conn,,,endArrow=none;html=1;,0,0,is_about,
c_id,CustomerID,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,95,45,customer,
c_name,Name,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,customer,
c_email,Email,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,customer,
o_id,OrderID,ellipse;whiteSpace=wrap;html=1;fillColor=#d5e8d4;strokeColor=#82b366;fontColor=#000000;,90,40,order,
o_date,OrderDate,ellipse;whiteSpace=wrap;html=1;fillColor=#d5e8d4;strokeColor=#82b366;fontColor=#000000;,90,40,order,
o_total,TotalAmount,ellipse;whiteSpace=wrap;html=1;fillColor=#d5e8d4;strokeColor=#82b366;fontColor=#000000;,95,45,order,
cp_qty,Quantity,ellipse;whiteSpace=wrap;html=1;fillColor=#f5f5f5;strokeColor=#666666;fontColor=#000000;,90,40,contains_product,
cp_price,UnitPrice,ellipse;whiteSpace=wrap;html=1;fillColor=#f5f5f5;strokeColor=#666666;fontColor=#000000;,90,40,contains_product,
p_id,ProductID,ellipse;whiteSpace=wrap;html=1;fillColor=#fff2cc;strokeColor=#d6b656;fontColor=#000000;,90,40,product,
p_name,Name,ellipse;whiteSpace=wrap;html=1;fillColor=#fff2cc;strokeColor=#d6b656;fontColor=#000000;,90,40,product,
p_price,Price,ellipse;whiteSpace=wrap;html=1;fillColor=#fff2cc;strokeColor=#d6b656;fontColor=#000000;,90,40,product,
p_stock,Stock,ellipse;whiteSpace=wrap;html=1;fillColor=#fff2cc;strokeColor=#d6b656;fontColor=#000000;,90,40,product,
cat_id,CategoryID,ellipse;whiteSpace=wrap;html=1;fillColor=#f5f5f5;strokeColor=#666666;fontColor=#000000;,95,45,category,
cat_name,Name,ellipse;whiteSpace=wrap;html=1;fillColor=#f5f5f5;strokeColor=#666666;fontColor=#000000;,90,40,category,
cat_desc,Description,ellipse;whiteSpace=wrap;html=1;fillColor=#f5f5f5;strokeColor=#666666;fontColor=#000000;,90,40,category,
pay_id,PaymentID,ellipse;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;fontColor=#000000;,90,40,payment,
pay_amount,Amount,ellipse;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;fontColor=#000000;,90,40,payment,
pay_method,PaymentMethod,ellipse;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;fontColor=#000000;,105,45,payment,
pay_date,Date,ellipse;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;fontColor=#000000;,90,40,payment,
r_id,ReviewID,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,review,
r_rating,Rating,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,review,
r_date,Date,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,review,
r_comment,Comment,ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontColor=#000000;,90,40,review,
```

---

## 🎨 Penjelasan Elemen Visual

- **Customer** berwarna Biru (`fillColor=#6699ff`).
- **Order** berwarna Hijau Muda (`fillColor=#8cd98c`).
- **Product** berwarna Oranye (`fillColor=#ff9933`).
- **Payment** berwarna Pink (`fillColor=#ff8080`).
- **Review** berwarna Hijau Toska / Teal (`fillColor=#33cccc`).
- **Category** berwarna Ungu (`fillColor=#b380ff`).
- **Relasi (Diamond)** disesuaikan dengan skema warna aslinya dan berisi kardinalitas (`1`, `N`, `M`) pada garisnya.
- **Atribut (Oval)** dikelompokkan sesuai entitasnya.
