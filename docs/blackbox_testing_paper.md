# JURNAL ILMIAH: ANALISIS KUALITAS FUNGSIONAL APLIKASI WEB DECKLAB MENGGUNAKAN METODE EQUIVALENCE PARTITIONING DAN BOUNDARY VALUE ANALYSIS

---

**Jenis Dokumen:** Jurnal Ilmiah / Laporan Penelitian Utama (Dokumen 1)  
**Tanggal Pengujian:** 6 Juli 2026  
**Versi Dokumen:** 1.0  
**Dokumen Pendamping:** [blackbox_testing_appendix.md](file:///d:/DESKTOP/DeckLab/Web_decklab/docs/blackbox_testing_appendix.md) (Rincian 112 Test Cases)

---

## ABSTRAK

Penelitian ini memaparkan proses evaluasi kualitas fungsional aplikasi web DeckLab, platform kustomisasi skateboard berbasis Laravel 11. Pengujian fungsional dilakukan secara sistematis menggunakan pendekatan *Blackbox Testing* dengan teknik *Equivalence Partitioning* (EP) dan *Boundary Value Analysis* (BVA). Sebanyak 112 skenario uji dirancang untuk memverifikasi fungsionalitas pada 7 modul utama. Hasil eksekusi menggunakan PHPUnit 11 menunjukkan keberhasilan 100% setelah ditemukannya 2 *defect* kritis berkategori *High Severity*. Defect pertama berupa *RouteNotFoundException* akibat absennya konfigurasi pengalihan guard `auth:customer`. Defect kedua berupa *InvalidArgumentException* yang disebabkan oleh hilangnya berkas tampilan `orders.status`. Hasil penelitian ini menyimpulkan bahwa aplikasi DeckLab memenuhi standar *Functional Suitability* setelah dilakukan langkah remediasi defect. Rincian skenario pengujian dimuat secara terpisah pada Dokumen Lampiran (Appendix).

**Kata Kunci:** *blackbox testing*, *equivalence partitioning*, *boundary value analysis*, Laravel, penjaminan mutu perangkat lunak.

---

## I. PENDAHULUAN

### 1.1 Latar Belakang
Pada era digital, kualitas aplikasi perdagangan elektronik (*e-commerce*) sangat krusial dalam mempertahankan loyalitas pengguna. DeckLab, sebagai platform kustomisasi skateboard berbasis Laravel 11, memiliki alur transaksi kompleks yang membutuhkan presisi tinggi. Untuk menjamin keandalannya, diperlukan pengujian sistematis sebelum sistem dirilis secara luas (Pressman & Maxim, 2020).

### 1.2 Rumusan Masalah
1. Bagaimana fungsionalitas utama aplikasi DeckLab diuji secara komprehensif tanpa melibatkan pengujian kode internal (*whitebox*)?
2. Defect apa saja yang ditemukan dalam alur bisnis DeckLab?
3. Apakah sistem memenuhi kriteria kelayakan rilis berdasarkan pengujian fungsionalitas?

### 1.3 Tujuan Penelitian
Mengukur *pass rate* fungsionalitas aplikasi DeckLab, mengidentifikasi celah kesalahan sistem, serta menyediakan *regression test suite* otomatis untuk mempermudah pemeliharaan jangka panjang.

---

## II. TINJAUAN PUSTAKA

### 2.1 Blackbox Testing
*Blackbox testing* berfokus pada pengujian fungsionalitas aplikasi berdasarkan spesifikasi kebutuhan sistem. Teknik ini memposisikan penguji seolah-olah menjadi pengguna akhir (Myers et al., 2012).

### 2.2 Equivalence Partitioning (EP) dan Boundary Value Analysis (BVA)
EP membagi domain input menjadi beberapa partisi kelas valid dan invalid. BVA memperluas EP dengan menguji titik ekstrem batas partisi tersebut (Beizer, 1995). Gabungan kedua metode ini sangat efisien dalam meminimalkan jumlah *test case* namun tetap mempertahankan cakupan deteksi kesalahan yang optimal.

### 2.3 Automated Testing dengan PHPUnit
Laravel mengintegrasikan PHPUnit untuk melakukan HTTP Feature Testing. Fitur ini memungkinkan simulasi request HTTP secara cepat dan bersih menggunakan database in-memory (SQLite) dan transaksi rollback (Otwell, 2023).

---

## III. METODOLOGI PENELITIAN

### 3.1 Alur Pengujian
Pengujian dirancang melalui tahapan analisis dokumen spesifikasi kebutuhan, perancangan skenario uji EP & BVA, penulisan kode test, eksekusi test runner, hingga analisis log kegagalan.

### 3.2 Pembagian Modul Uji
Pengujian dibagi secara modular sebagai berikut:
1. **Customer Authentication (`CustomerAuthTest`):** Siklus masuk, keluar, dan keamanan route.
2. **Cart Management (`CartTest`):** Manipulasi isi keranjang belanja.
3. **Checkout Process (`CheckoutTest`):** Alur validasi dan pembuatan pesanan.
4. **Order Management (`OrderTest`):** Pelacakan status dan pembayaran.
5. **Showcase Feature (`ShowcaseTest`):** Fitur sosial galeri desain skateboard.
6. **Customer Profile (`CustomerProfileTest`):** Manajemen profil data diri.
7. **Product Pages (`ProductPageTest`):** Aksesibilitas navigasi halaman publik.

---

## IV. RINGKASAN HASIL PENELITIAN

Proses eksekusi test runner menghasilkan metrik pengujian sebagai berikut:

| Nama Modul | Kode Test Class | Total Kasus Uji | Lulus | Gagal | Hasil Akhir |
|------------|-----------------|-----------------|-------|-------|-------------|
| Autentikasi | `CustomerAuthTest` | 15 | 15 | 0 | ✅ Lulus |
| Keranjang | `CartTest` | 18 | 18 | 0 | ✅ Lulus |
| Checkout | `CheckoutTest` | 19 | 19 | 0 | ✅ Lulus |
| Pesanan | `OrderTest` | 15 | 15 | 0 | ✅ Lulus |
| Showcase | `ShowcaseTest` | 16 | 16 | 0 | ✅ Lulus |
| Profil | `CustomerProfileTest` | 11 | 11 | 0 | ✅ Lulus |
| Halaman Produk| `ProductPageTest` | 18 | 18 | 0 | ✅ Lulus |
| **Total** | | **112** | **112** | **0** | **100% Lulus**|

---

## V. EVALUASI TEMUAN DEFECT (BUG ANALYSIS)

Selama proses testing, ditemukan 2 defect kritis berkategori *High Severity* yang menyebabkan kegagalan sistem total pada alurnya masing-masing.

### 5.1 BUG-01: Pengecualian Route Hilang (RouteNotFoundException)
*   **Akar Masalah:** Sistem pengalihan tamu (*guest redirection*) pada middleware autentikasi bawaan Laravel secara default mengarah ke route bernama `login`. Namun, DeckLab mendefinisikan route login-nya sebagai `customer.login`.
*   **Dampak:** Akses ke halaman `/account/profile` atau `/account/orders` oleh tamu tidak dialihkan dengan ramah, melainkan memicu error internal server HTTP 500.
*   **Remediasi:** Menambahkan konfigurasi eksplisit pada berkas konfigurasi bootstrap:
    ```php
    $middleware->redirectGuestsTo(function ($request) {
        return route('customer.login');
    });
    ```

### 5.2 BUG-02: View Status Pesanan Tidak Ditemukan (View Not Found)
*   **Akar Masalah:** Logika `OrderController@status` telah dideklarasikan untuk memanggil view `orders.status`, tetapi berkas fisik `resources/views/orders/status.blade.php` tidak pernah dibuat oleh pengembang.
*   **Dampak:** Halaman pelacakan pesanan pelanggan `/order/{order_number}/status` selalu memicu kegagalan HTTP 500 bagi pengguna.
*   **Remediasi:** Merancang dan mengimplementasikan template Blade interaktif baru di direktori `resources/views/orders/status.blade.php`.

---

## VI. KESIMPULAN DAN SARAN

### 6.1 Kesimpulan
Pengujian fungsionalitas dengan 112 skenario membuktikan bahwa aplikasi DeckLab telah memiliki dasar fungsionalitas yang kuat setelah 2 defect kritis diperbaiki. Penggunaan metode EP dan BVA berhasil menyaring kesalahan krusial pada alur autentikasi dan status manajemen.

### 6.2 Saran
1. **Integrasi CI/CD:** Mengintegrasikan suite pengujian fungsional ini ke dalam alur GitHub Actions untuk mencegah terjadinya regresi di masa mendatang.
2. **Pengujian UI:** Mengembangkan pengujian berbasis browser (misalnya Laravel Dusk atau Playwright) untuk memastikan antarmuka interaktif AlpineJS berjalan lancar.

---

## DAFTAR PUSTAKA

Beizer, B. (1995). *Black-box testing: Techniques for functional testing of software and systems*. John Wiley & Sons.

Myers, G. J., Sandler, C., & Badgett, T. (2012). *The art of software testing* (3rd ed.). John Wiley & Sons.

Otwell, T. (2023). *Laravel documentation: Testing*. Laravel LLC.

Pressman, R. S., & Maxim, B. R. (2020). *Software engineering: A practitioner's approach* (9th ed.). McGraw-Hill.
