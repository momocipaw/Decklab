# APPENDIX / LAMPIRAN: DETAIL KASUS UJI (112 TEST CASES) BLACKBOX TESTING DECKLAB

---

**Jenis Dokumen:** Lampiran Teknis / Rincian Test Cases (Dokumen 2)  
**Tanggal Pengujian:** 6 Juli 2026  
**Dokumen Utama:** [blackbox_testing_paper.md](file:///d:/DESKTOP/DeckLab/Web_decklab/docs/blackbox_testing_paper.md) (Laporan Penelitian Utama)

---

### 🔐 1. Modul Customer Authentication (`CustomerAuthTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-AUTH-001 | Registrasi dengan data lengkap | `name`, `email`, `password`, `password_confirmation`, `phone` | Akun baru tersimpan di DB, dialihkan ke halaman utama | ✅ Lulus |
| TC-AUTH-002 | Registrasi gagal — Email duplikat | `email` yang sudah terdaftar sebelumnya | Gagal dengan error validasi `email` | ✅ Lulus |
| TC-AUTH-003 | Registrasi gagal — Password konfirmasi tidak cocok | `password` ≠ `password_confirmation` | Gagal dengan error validasi `password` | ✅ Lulus |
| TC-AUTH-004 | Registrasi gagal — Password terlalu pendek | `password` = 3 karakter (< 8 karakter) | Gagal dengan error validasi `password` | ✅ Lulus |
| TC-AUTH-005 | Registrasi gagal — Nama tidak diisi | `name` = `""` | Gagal dengan error validasi `name` | ✅ Lulus |
| TC-AUTH-006 | Login sukses dengan kredensial benar | `email` & `password` valid | Pengguna terautentikasi dan dialihkan ke home | ✅ Lulus |
| TC-AUTH-007 | Login gagal — Password salah | `email` terdaftar, `password` salah | Gagal dengan error validasi `email` | ✅ Lulus |
| TC-AUTH-008 | Login gagal — Email tidak terdaftar | `email` acak, `password` acak | Gagal dengan error validasi `email` | ✅ Lulus |
| TC-AUTH-009 | Keluar dari akun (Logout) | Pengguna sedang masuk | Sesi dihancurkan, kembali ke status tamu | ✅ Lulus |
| TC-AUTH-010 | Halaman login dapat diakses tamu | `GET /account/login` | HTTP status 200 | ✅ Lulus |
| TC-AUTH-011 | Halaman register dapat diakses tamu | `GET /account/register` | HTTP status 200 | ✅ Lulus |
| TC-AUTH-012 | Pengguna masuk dilarang ke halaman login | `actingAs(customer) + GET /account/login` | Dialihkan ke dashboard/riwayat pesanan | ✅ Lulus |
| TC-AUTH-013 | Pengguna masuk dilarang ke halaman register | `actingAs(customer) + GET /account/register` | Dialihkan ke dashboard/riwayat pesanan | ✅ Lulus |
| TC-AUTH-014 | Halaman profil terlindungi | Tamu mengakses `/account/profile` | Dialihkan secara aman ke `/account/login` | ✅ Lulus |
| TC-AUTH-015 | Halaman orders terlindungi | Tamu mengakses `/account/orders` | Dialihkan secara aman ke `/account/login` | ✅ Lulus |

---

### 🛒 2. Modul Cart Management (`CartTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-CART-001 | Halaman keranjang belanja dapat diakses | `GET /cart` | HTTP status 200 | ✅ Lulus |
| TC-CART-002 | Menambahkan skateboard deck ke keranjang | `deck_id` valid, `color`, `effect=matte` | Item tersimpan di sesi keranjang belanja | ✅ Lulus |
| TC-CART-003 | Gagal menambah deck — ID tidak terdaftar | `deck_id=9999` | Gagal dengan error validasi | ✅ Lulus |
| TC-CART-004 | Kustomisasi gloss menambah biaya | `effect=glossy` | Properti biaya bertambah Rp 50.000 | ✅ Lulus |
| TC-CART-005 | Kustomisasi matte tidak menambah biaya | `effect=matte` | Biaya kustomisasi Rp 0 | ✅ Lulus |
| TC-CART-006 | Menambahkan roda (wheel) | `wheel_id` valid | Roda berhasil dimasukkan ke keranjang | ✅ Lulus |
| TC-CART-007 | Gagal menambah roda — ID tidak terdaftar | `wheel_id=9999` | Gagal dengan error validasi | ✅ Lulus |
| TC-CART-008 | Menambahkan truck dengan ukuran valid | `truck_id` valid, `size=139` | Truck ditambahkan dengan ukuran 139 | ✅ Lulus |
| TC-CART-009 | Gagal menambah truck — Ukuran tidak didukung | `size=200` | Gagal dengan error validasi | ✅ Lulus |
| TC-CART-010 | Menambahkan griptape | `griptape_id` valid | Griptape berhasil masuk keranjang | ✅ Lulus |
| TC-CART-011 | Gagal menambah griptape — ID tidak terdaftar | `griptape_id=9999` | Gagal dengan error validasi | ✅ Lulus |
| TC-CART-012 | Memperbarui jumlah item (update qty) | `PATCH /cart/0`, `quantity=3` | Jumlah item di sesi keranjang berubah menjadi 3 | ✅ Lulus |
| TC-CART-013 | Gagal update qty — Kurang dari 1 (BVA) | `quantity=0` | Gagal dengan error validasi kuantitas | ✅ Lulus |
| TC-CART-014 | Gagal update qty — Lebih dari 10 (BVA) | `quantity=11` | Gagal dengan error validasi kuantitas | ✅ Lulus |
| TC-CART-015 | Menghapus item dari keranjang | `DELETE /cart/0` | Item dihapus dari sesi keranjang | ✅ Lulus |
| TC-CART-016 | Menghapus item via request AJAX | `DELETE /cart/0` (JSON Request) | Respons JSON sukses dengan jumlah item terbaru | ✅ Lulus |
| TC-CART-017 | Sesi dapat menampung beragam produk | 4 produk berbeda | Semua item tersimpan secara paralel | ✅ Lulus |
| TC-CART-018 | Teks kustomisasi deck > 30 karakter ditolak | `text_content` = 31 karakter | Gagal dengan error panjang karakter | ✅ Lulus |

---

### 💳 3. Modul Checkout Process (`CheckoutTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-CHK-001 | Checkout sukses dengan data lengkap | Keranjang terisi, form pengiriman valid | Pesanan terbuat di DB, keranjang dikosongkan | ✅ Lulus |
| TC-CHK-002 | Checkout sukses mengalihkan pengguna | Form valid | Dialihkan ke halaman konfirmasi pesanan | ✅ Lulus |
| TC-CHK-003 | Gagal checkout karena keranjang kosong | Keranjang kosong, form valid | Dialihkan kembali dengan pesan error | ✅ Lulus |
| TC-CHK-004 | Gagal checkout — Nama kosong | `customer_name = ""` | Error validasi `customer_name` | ✅ Lulus |
| TC-CHK-005 | Gagal checkout — Email salah format | `customer_email = "invalid-email"` | Error validasi `customer_email` | ✅ Lulus |
| TC-CHK-006 | Gagal checkout — Nomor telepon kosong | `customer_phone = ""` | Error validasi `customer_phone` | ✅ Lulus |
| TC-CHK-007 | Gagal checkout — Alamat kosong | `shipping_address = ""` | Error validasi `shipping_address` | ✅ Lulus |
| TC-CHK-008 | Gagal checkout — Kota kosong | `destination_city_id = ""` | Error validasi `destination_city_id` | ✅ Lulus |
| TC-CHK-009 | Gagal checkout — ID Kota tidak valid | `destination_city_id = 0` | Error validasi `destination_city_id` | ✅ Lulus |
| TC-CHK-010 | Gagal checkout — Rekening bank tidak dikenal | `bank_destination = "paypal"` | Error validasi `bank_destination` | ✅ Lulus |
| TC-CHK-011 | Menerima bank Mandiri, BCA, dan BRI | `bank_destination` = `bca` / `bri` / `mandiri` | Lolos validasi bank | ✅ Lulus |
| TC-CHK-012 | Gagal checkout — Kurir kosong | `courier = ""` | Error validasi `courier` | ✅ Lulus |
| TC-CHK-013 | Gagal checkout — Layanan kurir kosong | `shipping_service = ""` | Error validasi `shipping_service` | ✅ Lulus |
| TC-CHK-014 | Catatan pengiriman bersifat opsional | `delivery_notes = ""` | Pesanan berhasil dibuat | ✅ Lulus |
| TC-CHK-015 | Format nomor order sesuai standar | Pesanan berhasil dibuat | Format `DL-YYYYMMDD-XXXX` (cth: DL-20260706-0001) | ✅ Lulus |
| TC-CHK-016 | Autentikasi terikat pada data pesanan | Pelanggan masuk | Kolom `customer_id` di DB terisi ID pelanggan | ✅ Lulus |
| TC-CHK-017 | Tamu tidak memiliki ikatan ID pesanan | Tamu | Kolom `customer_id` di DB bernilai `null` | ✅ Lulus |
| TC-CHK-018 | Membuat data pembayaran kosong baru | Checkout sukses | Record pembayaran dibuat dengan status pending | ✅ Lulus |
| TC-CHK-019 | Jumlah item pesanan sinkron dengan isi keranjang | Keranjang memiliki 3 item | 3 item tersimpan di tabel `order_items` | ✅ Lulus |

---

### 📦 4. Modul Order Management (`OrderTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-ORD-001 | Halaman konfirmasi pesanan dapat diakses | `GET /order/{number}/confirmation` | HTTP status 200 | ✅ Lulus |
| TC-ORD-002 | Halaman konfirmasi menampilkan detail pesanan | Nomor order valid | Menampilkan data nominal transfer dan nama pemesan | ✅ Lulus |
| TC-ORD-003 | Konfirmasi pesanan tidak ditemukan | Nomor order salah | HTTP status 404 | ✅ Lulus |
| TC-ORD-004 | Sukses unggah bukti pembayaran | File gambar, `sender_bank`, `sender_name` | Bukti terunggah, status berubah menjadi paid | ✅ Lulus |
| TC-ORD-005 | Gagal unggah — Berkas kosong | Tanpa melampirkan berkas | Error validasi `proof_image` | ✅ Lulus |
| TC-ORD-006 | Gagal unggah — Format salah (PDF) | Berkas dokumen PDF | Error validasi `proof_image` | ✅ Lulus |
| TC-ORD-007 | Gagal unggah — Berkas > 2MB (BVA) | Gambar berukuran 2.5MB | Error validasi `proof_image` | ✅ Lulus |
| TC-ORD-008 | Gagal unggah — Bank pengirim kosong | `sender_bank = ""` | Error validasi `sender_bank` | ✅ Lulus |
| TC-ORD-009 | Gagal unggah — Nama pengirim kosong | `sender_name = ""` | Error validasi `sender_name` | ✅ Lulus |
| TC-ORD-010 | Halaman pelacakan status pesanan diakses | `GET /order/{number}/status` | HTTP status 200 | ✅ Lulus |
| TC-ORD-011 | Pelacakan status tidak ditemukan | Nomor order salah | HTTP status 404 | ✅ Lulus |
| TC-ORD-012 | Status pesanan menampilkan tahapan proses | Skenario pesanan pending | Menampilkan indikator "Menunggu Pembayaran" | ✅ Lulus |
| TC-ORD-013 | Melihat riwayat pesanan pribadi | Pelanggan masuk | Riwayat transaksi tampil | ✅ Lulus |
| TC-ORD-014 | Tamu dilarang mengakses riwayat pesanan | Tamu | Dialihkan ke halaman login | ✅ Lulus |
| TC-ORD-015 | Penomoran pesanan berurutan per hari | Pembuatan pesanan kedua di hari sama | Angka nomor pesanan naik (0001 → 0002) | ✅ Lulus |

---

### 🎨 5. Modul Showcase Feature (`ShowcaseTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-SHW-001 | Akses galeri showcase publik | `GET /showcase` | HTTP status 200 | ✅ Lulus |
| TC-SHW-002 | Filter status showcase di galeri | Data campuran approved dan pending | Hanya desain skateboard disetujui yang tampil | ✅ Lulus |
| TC-SHW-003 | Tamu unggah karya dengan nama | Gambar, `title`, `submitted_by = "Dewi"` | Tersimpan di DB dengan status belum disetujui | ✅ Lulus |
| TC-SHW-004 | Tamu gagal unggah — Tanpa nama pembuat | Tanpa field `submitted_by` | Error validasi `submitted_by` | ✅ Lulus |
| TC-SHW-005 | Pelanggan masuk unggah karya otomatis | Pelanggan login | `submitted_by` otomatis terisi nama pelanggan | ✅ Lulus |
| TC-SHW-006 | Gagal unggah karya — Berkas kosong | Tanpa berkas gambar | Error validasi `image` | ✅ Lulus |
| TC-SHW-007 | Gagal unggah karya — Berkas PDF | Dokumen PDF | Error validasi `image` | ✅ Lulus |
| TC-SHW-008 | Gagal unggah karya — Ukuran > 2MB (BVA) | Gambar berukuran 3MB | Error validasi `image` | ✅ Lulus |
| TC-SHW-009 | Judul karya terlalu panjang (BVA) | `title` = 101 karakter | Error validasi `title` | ✅ Lulus |
| TC-SHW-010 | Deskripsi karya terlalu panjang (BVA) | `description` = 501 karakter | Error validasi `description` | ✅ Lulus |
| TC-SHW-011 | Deskripsi karya bersifat opsional | `description = ""` | Unggah karya sukses | ✅ Lulus |
| TC-SHW-012 | Menyukai karya yang telah disetujui (Like) | `POST /showcase/{id}/like` | Menambahkan angka suka (likes + 1) | ✅ Lulus |
| TC-SHW-013 | Batal menyukai karya (Unlike) | Klik tombol suka untuk kedua kali | Mengurangi angka suka (likes - 1) | ✅ Lulus |
| TC-SHW-014 | Dilarang menyukai karya berstatus pending | ID karya berstatus pending | HTTP status 404 | ✅ Lulus |
| TC-SHW-015 | Dilarang menyukai karya yang tidak eksis | `id = 9999` | HTTP status 404 | ✅ Lulus |
| TC-SHW-016 | Gagal unggah karya — Judul kosong | `title = ""` | Error validasi `title` | ✅ Lulus |

---

### 👤 6. Modul Customer Profile (`CustomerProfileTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-PROF-001 | Akses halaman ubah profil | Pelanggan masuk | HTTP status 200 | ✅ Lulus |
| TC-PROF-002 | Sukses memperbarui informasi profil | `name`, `email`, `phone`, `address` | Data terupdate di DB | ✅ Lulus |
| TC-PROF-003 | Gagal memperbarui — Nama kosong | `name = ""` | Error validasi `name` | ✅ Lulus |
| TC-PROF-004 | Gagal memperbarui — Format email salah | `email = "wrong-format"` | Error validasi `email` | ✅ Lulus |
| TC-PROF-005 | Gagal memperbarui — Email telah terdaftar | `email` milik pelanggan lain | Error validasi `email` | ✅ Lulus |
| TC-PROF-006 | Sukses memperbarui dengan email sendiri | `email` = email saat ini | Berhasil memperbarui tanpa error | ✅ Lulus |
| TC-PROF-007 | Nomor telepon bersifat opsional | `phone = ""` | Berhasil memperbarui | ✅ Lulus |
| TC-PROF-008 | Nomor telepon terlalu panjang (BVA) | `phone` = 21 karakter | Error validasi `phone` | ✅ Lulus |
| TC-PROF-009 | Alamat rumah bersifat opsional | `address = ""` | Berhasil memperbarui | ✅ Lulus |
| TC-PROF-010 | Tamu dilarang mengubah profil | Tamu melakukan `PUT /account/profile` | Dialihkan secara aman ke halaman login | ✅ Lulus |
| TC-PROF-011 | Nama profil terlalu panjang (BVA) | `name` = 256 karakter | Error validasi `name` | ✅ Lulus |

---

### 🌐 7. Modul Product Pages (`ProductPageTest`)

| TC-ID | Skenario Pengujian | Data Uji | Hasil yang Diharapkan | Status |
|-------|-------------------|----------|-------------------|--------|
| TC-PAGE-001 | Akses halaman utama (Landing Page) | `GET /` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-002 | Akses halaman katalog deck | `GET /deck-selection` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-003 | Akses kustomisasi deck — Ukuran valid | `GET /decks?size=8.0` | Halaman kustomisasi deck terbuka | ✅ Lulus |
| TC-PAGE-004 | Kustomisasi deck tidak ditemukan (404) | `GET /decks?size=9.5` (tidak ada di DB) | HTTP status 404 | ✅ Lulus |
| TC-PAGE-005 | Akses halaman katalog roda | `GET /wheels-selection` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-006 | Akses kustomisasi roda — Hardness valid | `GET /wheels?hardness=soft` | Halaman kustomisasi roda terbuka | ✅ Lulus |
| TC-PAGE-007 | Kustomisasi roda tidak ditemukan (404) | `GET /wheels?hardness=super_hard` | HTTP status 404 | ✅ Lulus |
| TC-PAGE-008 | Akses halaman katalog truck | `GET /trucks-selection` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-009 | Akses halaman truck tipe standard | `GET /standard` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-010 | Akses halaman truck tipe hollow | `GET /hollow` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-011 | Akses halaman truck tipe titanium | `GET /titanium` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-012 | Akses halaman katalog griptape | `GET /griptape-selection` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-013 | Akses halaman kustomisasi griptape | `GET /griptape` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-014 | Akses halaman galeri showcase publik | `GET /showcase` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-015 | Akses halaman keranjang belanja | `GET /cart` | HTTP status 200 | ✅ Lulus |
| TC-PAGE-016 | Katalog deck menyembunyikan produk tidak aktif| Deck aktif dan non-aktif di DB | Hanya deck berstatus aktif yang dapat dipilih | ✅ Lulus |
| TC-PAGE-017 | Pilihan efek glossy roda mengubah nilai | Memilih glossy saat tambah roda | Biaya kustomisasi roda bertambah Rp 50.000 | ✅ Lulus |
| TC-PAGE-018 | Teks kustomisasi griptape tersimpan | Custom teks "DECKLAB" | Parameter tersimpan di keranjang belanja | ✅ Lulus |
