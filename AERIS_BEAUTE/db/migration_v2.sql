-- Migrasi v2: menyesuaikan database dengan tampilan toko terbaru.
-- Jalankan SETELAH database_aeris_beaute_revisi.sql berhasil diimpor.
-- mysql -u root -p db_aeris_beaute < migration_v2.sql

START TRANSACTION;

-- 1) Kategori baru "Special Event" untuk The Coco Vanity Bag
INSERT INTO `kategori` (`nama_kategori`, `slug`, `deskripsi`) VALUES
  ('Special Event', 'special-event',
   'Koleksi edisi khusus Aeris Beaute untuk momen dan perayaan istimewa.');

-- 2) Kolom tambahan di tabel produk: deskripsi pemasaran & penanda favorit
ALTER TABLE `produk`
  ADD COLUMN `tagline`           VARCHAR(255) DEFAULT NULL COMMENT 'Kutipan singkat/tagline produk' AFTER `deskripsi`,
  ADD COLUMN `deskripsi_panjang` TEXT         DEFAULT NULL COMMENT 'Paragraf deskripsi lengkap' AFTER `tagline`,
  ADD COLUMN `keunggulan_1`      VARCHAR(255) DEFAULT NULL AFTER `deskripsi_panjang`,
  ADD COLUMN `keunggulan_2`      VARCHAR(255) DEFAULT NULL AFTER `keunggulan_1`,
  ADD COLUMN `keunggulan_3`      VARCHAR(255) DEFAULT NULL AFTER `keunggulan_2`,
  ADD COLUMN `is_best_seller`    TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = tampil di halaman Best Seller' AFTER `status`;

-- 3) Tabel favorit pelanggan (dipakai halaman Profil > Favorit)
CREATE TABLE `favorit` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id`   INT NOT NULL,
  `produk_id`     INT NOT NULL,
  `dibuat_pada`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_favorit` (`pengguna_id`, `produk_id`),
  CONSTRAINT `fk_favorit_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_favorit_produk`   FOREIGN KEY (`produk_id`)   REFERENCES `produk` (`id`)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Produk favorit yang disimpan pelanggan';

-- 4) Pindahkan The Coco Vanity Bag ke kategori "Special Event"
UPDATE `produk` SET `kategori_id` = (SELECT id FROM `kategori` WHERE `slug` = 'special-event')
WHERE `kode_produk` = 'AB009';

-- 5) Tandai 3 produk sebagai Best Seller
UPDATE `produk` SET `is_best_seller` = 1 WHERE `kode_produk` IN ('AB009','AB007','AB010');

-- 6) Perbarui nama file foto produk (lihat public/img/)
UPDATE `produk` SET `gambar` = 'aeris_soap_fine_linen.jpg'        WHERE `kode_produk` = 'AB001';
UPDATE `produk` SET `gambar` = 'aeris_soap_sparkling_soda.jpg'    WHERE `kode_produk` = 'AB002';
UPDATE `produk` SET `gambar` = 'aeris_soap_candy_pop.jpg'         WHERE `kode_produk` = 'AB003';
UPDATE `produk` SET `gambar` = 'aeris_soap_jasmine_rouge.jpg'     WHERE `kode_produk` = 'AB004';
UPDATE `produk` SET `gambar` = 'aeris_soap_lavender.jpg'          WHERE `kode_produk` = 'AB005';
UPDATE `produk` SET `gambar` = 'aeris_soap_blooming_rose.jpg'     WHERE `kode_produk` = 'AB006';
UPDATE `produk` SET `gambar` = 'aeris_brush_onyx20.jpg'           WHERE `kode_produk` = 'AB007';
UPDATE `produk` SET `gambar` = 'aeris_brush_signature_baby.jpg'   WHERE `kode_produk` = 'AB008';
UPDATE `produk` SET `gambar` = 'aeris_bag_coco_vanity.jpg'        WHERE `kode_produk` = 'AB009';
UPDATE `produk` SET `gambar` = 'aeris_bag_loulou.jpg'             WHERE `kode_produk` = 'AB010';

-- 7) Deskripsi pemasaran (tagline, paragraf, 3 keunggulan) dari DESKRIPSI_PRODUK_AERIS_BEAUTE.docx
UPDATE `produk` SET
  `tagline`='Kesegaran lembut berkelas layaknya kain bersih yang baru disetrika.',
  `deskripsi_panjang`='Hadirkan sensasi mandi yang bersih, menenangkan, dan berkelas dengan Aeris Beaute Blendie Bar Soap varian Fine Linen. Dirancang khusus untuk membersihkan kulit secara lembut sekaligus menjadi pembersih kuas maupun beauty sponge yang efektif, sabun batang ini memancarkan aroma segar dan elegan yang memberi kesan rapi sepanjang hari. Diperkaya dengan formulasi pelembap alami, kulit tetap terasa halus, kenyal, dan terhidrasi tanpa rasa kering atau tertarik setelah dibilas.',
  `keunggulan_1`='Aroma Fresh Fine Linen yang lembut, bersih, dan menenangkan.',
  `keunggulan_2`='Formulasi pelembap alami menjaga kelembapan kulit sepanjang hari.',
  `keunggulan_3`='Multifungsi: lembut untuk kulit tubuh sekaligus efektif mengangkat residu makeup pada beauty sponge & kuas.'
WHERE `kode_produk`='AB001';

UPDATE `produk` SET
  `tagline`='Ledakan kesegaran ceria untuk mengembalikan energi kulit Anda.',
  `deskripsi_panjang`='Segarkan kembali rutinitas harian Anda bersama Aeris Beaute Blendie Bar Soap varian Sparkling Soda. Menghadirkan sensasi aroma segar berkilau layaknya tegukan minuman soda dingin di hari yang cerah, sabun batang ini membantu mengangkat kotoran dan minyak berlebih dengan busa lembut yang melimpah. Pilihan ideal bagi Anda yang menginginkan kesegaran ekstra setelah beraktivitas seharian maupun untuk membersihkan alat makeup agar kembali higienis.',
  `keunggulan_1`='Aroma Fresh Sparkling Soda yang menyegarkan dan membangkitkan mood.',
  `keunggulan_2`='Membersihkan kulit secara menyeluruh tanpa mengikis kelembapan alaminya.',
  `keunggulan_3`='Praktis dan higienis untuk digunakan sehari-hari maupun saat bepergian.'
WHERE `kode_produk`='AB002';

UPDATE `produk` SET
  `tagline`='Manis, ceria, dan playful dalam setiap usapan busa lembut.',
  `deskripsi_panjang`='Manjakan diri dengan keharuman manis yang menggemaskan dari Aeris Beaute Blendie Bar Soap varian Candy Pop. Diciptakan bagi pecinta aroma sweet dan playful, sabun batang ini mengubah momen membersihkan kulit maupun mencuci aplikator makeup menjadi pengalaman yang menyenangkan. Busanya yang lembut membantu menjaga kulit tetap halus, bersih, dan harum manis memikat.',
  `keunggulan_1`='Aroma Sweet Candy Pop yang ceria, manis, dan tahan lama.',
  `keunggulan_2`='Tekstur busa lembut yang nyaman untuk penggunaan rutin.',
  `keunggulan_3`='Favorit untuk merawat kebersihan kulit maupun mengangkat noda makeup membandel pada sponge.'
WHERE `kode_produk`='AB003';

UPDATE `produk` SET
  `tagline`='Perpaduan floral romantis melati dan mawar merah yang memikat.',
  `deskripsi_panjang`='Rasakan kemewahan ritual perawatan diri lewat Aeris Beaute Blendie Bar Soap varian Jasmine Rouge. Memadukan keharuman bunga melati yang anggun dengan sentuhan romantis mawar merah, sabun batang ini memberikan nuansa elegan dan menenangkan di setiap pemakaian. Formulanya membersihkan secara optimal sambil meninggalkan jejak keharuman floral yang lembut pada kulit maupun alat rias Anda.',
  `keunggulan_1`='Kombinasi aroma Floral Jasmine & Red Rose yang mewah dan romantis.',
  `keunggulan_2`='Memberikan pengalaman mandi yang menenangkan serta menyegarkan indra.',
  `keunggulan_3`='Lembut di kulit dan membantu menjaga kelembutan tekstur kulit setelah dibilas.'
WHERE `kode_produk`='AB004';

UPDATE `produk` SET
  `tagline`='Relaksasi menenangkan untuk menemani waktu istirahat Anda.',
  `deskripsi_panjang`='Lepaskan penat setelah hari yang panjang dengan Aeris Beaute Blendie Bar Soap varian Lavender. Diperkaya dengan aroma bunga lavender yang menenangkan, sabun batang ini dirancang sempurna untuk rutinitas mandi sore atau sebelum tidur. Busa halusnya membersihkan kulit dengan lembut sekaligus membantu menciptakan suasana relaksasi yang damai dan nyaman.',
  `keunggulan_1`='Aroma Floral Lavender yang menenangkan pikiran dan tubuh.',
  `keunggulan_2`='Sempurna untuk rutinitas relaksasi sebelum beristirahat di malam hari.',
  `keunggulan_3`='Membersihkan kulit secara lembut sekaligus menjaga kelembapan alami kulit.'
WHERE `kode_produk`='AB005';

UPDATE `produk` SET
  `tagline`='Sentuhan feminin mawar mekar dengan ekstrak rosehip untuk kulit lembut bercahaya.',
  `deskripsi_panjang`='Pancarkan pesona feminin yang anggun dengan Aeris Beaute Blendie Bar Soap varian Blooming Rose. Hadir dengan aroma bunga mawar segar yang sedang bermekaran serta dilengkapi kandungan ekstrak rosehip, sabun batang ini membantu merawat kulit agar tampak lebih cerah, terasa halus, dan tetap lembap. Cocok digunakan untuk perawatan kulit harian maupun menjaga keharuman beauty tools Anda.',
  `keunggulan_1`='Aroma Floral Blooming Rose yang segar, lembut, dan feminin.',
  `keunggulan_2`='Mengandung ekstrak rosehip untuk membantu kulit tampak cerah dan terasa lembut.',
  `keunggulan_3`='Busa melimpah yang membersihkan tanpa membuat kulit terasa kering.'
WHERE `kode_produk`='AB006';

UPDATE `produk` SET
  `tagline`='Koleksi lengkap 15 kuas makeup profesional berbalut desain hitam elegan.',
  `deskripsi_panjang`='Wujudkan hasil riasan presisi layaknya makeup artist profesional dengan Aeris Beaute The Onyx 2.0 Brush Set. Set lengkap berisi 15 kuas esensial untuk wajah dan mata ini hadir dengan gagang hitam berkelas serta bulu sintetis ultra-lembut yang mampu mengangkat dan membaurkan produk powder, cream, maupun liquid secara merata tanpa menusuk kulit. Dilengkapi pouch penyimpanan eksklusif agar seluruh koleksi kuas tetap rapi dan terlindungi.',
  `keunggulan_1`='15 kuas lengkap mencakup kebutuhan complexion, contour, blush, hingga detail riasan mata.',
  `keunggulan_2`='Bulu sintetis vegan ultra-lembut, padat, dan minim rontok untuk hasil blending mulus.',
  `keunggulan_3`='Handle hitam ergonomis dengan desain mewah serta bonus pouch penyimpanan eksklusif.'
WHERE `kode_produk`='AB007';

UPDATE `produk` SET
  `tagline`='Set kuas mini praktis berisi 5 kuas esensial untuk riasan harian dan traveling.',
  `deskripsi_panjang`='Tampil memukau kapan saja dan di mana saja bersama Aeris Beaute The Signature Baby Brush Set. Terdiri dari 5 kuas ukuran travel-friendly yang ringkas dan ringan, set ini mencakup seluruh kuas utama untuk aplikasi riasan wajah dan mata sehari-hari. Desainnya yang kompak sangat mudah dimasukkan ke dalam pouch makeup, menjadikannya pilihan tepat bagi pemula maupun Anda yang aktif bepergian.',
  `keunggulan_1`='5 kuas esensial dalam ukuran mini yang ringan, ringkas, dan hemat tempat.',
  `keunggulan_2`='Bulu kuas super lembut yang ramah di kulit dan mudah digunakan oleh pemula.',
  `keunggulan_3`='Ideal untuk daily touch-up, perjalanan bisnis, maupun liburan.'
WHERE `kode_produk`='AB008';

UPDATE `produk` SET
  `tagline`='Vanity bag berkapasitas lega dengan tampilan kulit sintetis berpola dan cermin built-in.',
  `deskripsi_panjang`='Simpan dan tata seluruh koleksi skincare serta makeup Anda secara rapi dan mewah di dalam Aeris Beaute The Coco Vanity Bag. Dibalut material kulit sintetis bertekstur pola elegan, vanity bag ini memiliki kapasitas ruang yang luas untuk menampung berbagai ukuran produk kecantikan dengan aman. Dilengkapi cermin built-in di bagian dalam tutupnya, memudahkan Anda melakukan riasan atau touch-up dengan nyaman di mana pun berada.',
  `keunggulan_1`='Desain mewah bertekstur kulit sintetis berpola yang kokoh dan mudah dibersihkan.',
  `keunggulan_2`='Kapasitas interior lega untuk menyimpan botol skincare, palet makeup, hingga alat rias.',
  `keunggulan_3`='Dilengkapi cermin built-in praktis di bagian dalam untuk kemudahan merias wajah.'
WHERE `kode_produk`='AB009';

UPDATE `produk` SET
  `tagline`='Pouch kosmetik kulit sintetis warna nude yang minimalis, timeless, dan elegan.',
  `deskripsi_panjang`='Lengkapi gaya keseharian Anda dengan Aeris Beaute The Loulou Leather Pouch. Dibuat dari bahan kulit sintetis premium berwarna nude yang lembut dan timeless, pouch kosmetik ini memadukan estetika minimalis dengan fungsionalitas tinggi untuk menjaga perlengkapan rias tetap terorganisir di dalam tas. Tampilannya yang anggun menjadikannya pilihan sempurna baik untuk koleksi pribadi maupun sebagai hadiah istimewa.',
  `keunggulan_1`='Material kulit sintetis premium warna nude yang halus, tahan lama, dan tampak berkelas.',
  `keunggulan_2`='Siluet minimalis yang mudah dipadukan dan praktis dibawa di dalam tas harian maupun koper.',
  `keunggulan_3`='Pilihan hadiah elegan untuk orang terdekat atau pelengkap koleksi kecantikan pribadi.'
WHERE `kode_produk`='AB010';

COMMIT;
