# Aeris Beauté — Kode Sumber (PHP Native MVC + MySQL)

Ini adalah versi "kode sungguhan" dari prototipe web yang sebelumnya kita kerjakan
bersama di percakapan ini (HTML/JS di browser). Tampilan dan fiturnya dibuat
semirip mungkin dengan prototipe terakhir, memakai PHP, MySQL, HTML, CSS, dan
sedikit JavaScript (untuk laci keranjang).

## PENTING — belum pernah dijalankan
Lingkungan tempat saya menulis kode ini tidak punya PHP maupun MySQL, jadi kode
ini **belum pernah benar-benar dijalankan**. Saya sudah membaca ulang setiap
file dengan teliti dan memperbaiki beberapa bug yang saya temukan sendiri
(lihat bagian "Yang sudah diperbaiki" di bawah), tapi kemungkinan masih ada
salah ketik kecil yang baru ketahuan saat dijalankan. Jalankan dulu di
komputermu, lalu kabari saya error atau tampilan yang janggal supaya saya
perbaiki.

## Cara menjalankan
1. Pastikan sudah ada PHP 8+ dan MySQL 8 (atau MariaDB 10.2+) terpasang.
2. Impor database, berurutan:
   ```
   mysql -u root -p -e "CREATE DATABASE db_aeris_beaute"
   mysql -u root -p db_aeris_beaute < db/database_aeris_beaute_revisi.sql
   mysql -u root -p db_aeris_beaute < db/migration_v2.sql
   ```
3. Sesuaikan `app/config.php` (user/password MySQL, dan `base` bila dipasang
   di subfolder seperti XAMPP/cPanel, misalnya `/aeris_code/public`).
4. Jalankan server bawaan PHP dari folder proyek ini:
   ```
   php -S localhost:8000 index.php
   ```
   Buka http://localhost:8000
5. Pastikan folder `public/uploads/bukti/` bisa ditulis oleh PHP (untuk
   unggahan bukti transfer pelanggan).

## Akun demo
Semua akun di bawah memakai kata sandi **password123** (dari data SQL asli).
- **Pelanggan**: belum ada akun contoh yang bisa login langsung di versi ini,
  karena login pelanggan sekarang memerlukan pendaftaran akun (lihat bagian
  "Perubahan dari versi sebelumnya"). Daftar akun baru lewat halaman
  `/daftar`.
- **Staf** (masuk lewat `/portal/masuk`, pilih peran yang sesuai):
  - `admin@aerisbeaute.id` — Developer (superadmin, akses penuh)
  - `gudang@aerisbeaute.id` — Gudang (stok, kirim pesanan)
  - `kasir@aerisbeaute.id` — Kasir (verifikasi pembayaran, jurnal, laporan)

## Struktur proyek
```
index.php               front controller + tabel routing
app/config.php           pengaturan koneksi database & ongkir
app/core.php             koneksi PDO, helper (e, rp, url, breadcrumb, keranjang, dst.)
app/controllers/         Shop, Cart, Auth, Account, Admin
app/views/               tampilan toko (home, shop, detail, cart, checkout, login, dll.)
app/views/account/       halaman Profil pelanggan (Ringkasan/Riwayat/Keranjang/Favorit/Profil)
app/views/admin/         dashboard Portal Staf
app/views/pages/         About Us, FAQ, Terms, Privacy, Store Locations
public/css/              variables.css (palet warna & font) + app.css
public/js/app.js         menu dropdown, laci keranjang (AJAX), kolom cari mobile
public/img/               foto produk & foto pendukung
db/database_aeris_beaute_revisi.sql   skema asli
db/migration_v2.sql       tambahan: kategori Special Event, deskripsi produk,
                           penanda best seller, nama file foto, tabel favorit
```

## Fitur yang ada
**Toko (pelanggan)**
- Header dengan menu hamburger "Semua Kategori" (Bar Soap, Brush Set, Makeup
  Bag, Special Event), dropdown About Us, kolom cari, ikon keranjang, ikon
  profil.
- Laci keranjang geser dari kanan, terbuka otomatis saat "Tambah ke
  keranjang" ditekan, memakai AJAX (fetch) supaya tidak perlu memuat ulang
  halaman — dengan fallback pengiriman form biasa bila JavaScript mati.
- Breadcrumb (Home › Semua Kategori › nama kategori › nama produk) di semua
  halaman belanja, detail produk, Best Seller, dan About Us.
- Halaman produk dengan deskripsi lengkap (kutipan, paragraf, 3 keunggulan)
  dari `DESKRIPSI_PRODUK_AERIS_BEAUTE.docx`, dan kolom monogram khusus The
  Coco Vanity Bag.
- Login dan daftar akun terpisah untuk pelanggan (foto di samping form) dan
  staf (latar tekstur kayu, pilihan peran Kasir/Gudang/Developer).
- Halaman Profil pelanggan dengan 5 tab: Ringkasan, Riwayat Pesanan,
  Keranjang, Favorit, Profil & Alamat — termasuk unggah bukti transfer.
- Halaman Best Seller (3 produk pilihan) dan Store Locations, terpisah dari
  sistem kategori biasa.

**Portal Staf**
- Dashboard: Pendapatan Penjualan, Ringkasan Persediaan, Stok Rendah,
  Pesanan Terbaru.
- Stok: pencarian nama produk, filter kategori, dan form tambah produk baru.
- Pesanan: konfirmasi lunas (mencatat jurnal otomatis), kirim dengan nomor
  resi, selesai, batal (stok dikembalikan).
- Jurnal dan Laporan (pemasukan & pengeluaran, laba rugi).
- Sidebar menu di kiri, menu menyesuaikan peran yang masuk.

## Perubahan dari versi prototipe sebelumnya (keputusan saya)
- **Login pelanggan kini butuh pendaftaran akun** (tidak seperti versi
  prototipe awal yang membuat akun otomatis dari email apa saja), karena
  pada kode sungguhan ini perlu menyimpan kata sandi dengan benar
  (`password_hash`), bukan sekadar menyimpan di penyimpanan browser.
- **Favorit** disimpan di tabel baru `favorit` (lihat `migration_v2.sql`),
  karena skema SQL aslimu belum punya tabel ini.
- Isi halaman **Terms and Conditions** dan **Privacy** masih ringkasan,
  bukan naskah resmi — gantilah sebelum dipakai sungguhan.
- Produk **Best Seller** (Coco Vanity Bag, Onyx 2.0, Loulou Pouch) saya
  tandai sendiri lewat migrasi karena skema belum punya penanda ini.

## Yang sudah saya perbaiki sendiri saat menulis ulang
Beberapa bug yang saya temukan dan perbaiki sebelum file ini dibungkus:
- Fungsi `view()` tidak meneruskan data (`$title`, `$nav`, dst.) ke file
  layout — kalau tidak diperbaiki, Portal Staf akan error begitu dibuka.
- Pengalihan kembali ke halaman asal (tombol favorit) sebelumnya bisa
  menghasilkan alamat yang rusak; sekarang dipisah lewat `redirect_back()`.
- Tombol tambah/kurang jumlah di laci keranjang (AJAX) tidak selalu
  mengirim nilai yang benar di sejumlah peramban; sudah ditambahkan
  `event.submitter` di `app.js` supaya konsisten.

## Keterbatasan yang perlu kamu ketahui
- **Belum pernah dijalankan** (lihat peringatan di atas) — kemungkinan masih
  ada bug kecil.
- Saldo akun 601 (Beban Pengiriman) memakai pola pencatatan debit/kredit
  yang sama seperti contoh data SQL aslimu (ongkir dicatat sebagai kredit,
  bukan debit), yang membuat tandanya sedikit tidak lazim secara akuntansi.
  Laporan sudah dibuat memakai nilai mutlak agar tidak tampil minus ganda,
  tapi pola pencatatannya sendiri belum saya ubah — ini ikut keputusan
  data yang sudah ada di SQL, bukan keputusan baru dari saya.
- Reset kata sandi, hapus pesanan oleh pelanggan sendiri, dan pencarian
  produk dengan banyak filter belum ada.
- Keranjang tersimpan di session PHP (hilang saat sesi berakhir), belum
  disimpan permanen per akun di database.
