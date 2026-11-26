<section class="hero">
  <div class="t">
    <h1><?= e($hero['nama_varian'] ?? 'The Coco Vanity Bag') ?></h1>
    <p>Designed for Refined and Curated Lifestyle</p>
    <a class="btn p" href="<?= url('produk/' . ($hero['slug'] ?? '')) ?>">Discover</a>
  </div>
  <div class="v"><img src="<?= e(product_image($hero)) ?>" alt="<?= e($hero['nama_varian'] ?? '') ?>"></div>
</section>

<?php if ($potm): ?>
<section class="sec"><h2>Produk bulan ini</h2>
  <div class="potm">
    <div>
      <h3 style="font-size:28px"><?= e($potm['nama_varian']) ?></h3>
      <div class="big"><?= rp($potm['harga_jual']) ?></div>
      <p><?= e($potm['jumlah_per_kemasan']) ?> pcs untuk riasan harianmu. Stok tersedia <?= (int)$potm['stok'] ?>.</p>
      <a class="btn p" href="<?= url('produk/' . $potm['slug']) ?>">Beli sekarang</a>
    </div>
    <div><img src="<?= e(product_image($potm)) ?>" alt="<?= e($potm['nama_varian']) ?>"></div>
  </div>
</section>
<?php endif; ?>

<section class="sec mono">
  <div><img src="<?= e(product_image($hero)) ?>" alt="<?= e($hero['nama_varian'] ?? '') ?>"></div>
  <div>
    <h2>Monogram khusus untuk The Coco Vanity Bag</h2>
    <p style="color:var(--mut)">Buat tasmu jadi milikmu atau hadiah untuk orang tersayang dengan monogram emboss gratis. Pesanan monogram dikerjakan sebagai pre-order 7 hari.</p>
    <a class="btn" href="<?= url('produk/' . ($hero['slug'] ?? '')) ?>">Pesan tas ini</a>
  </div>
</section>

<section class="sec" id="faq"><h2>Pertanyaan umum</h2>
  <div style="max-width:760px;margin:auto">
    <details open><summary>Berapa lama pesanan diproses?</summary>
      <p>Untuk pengiriman domestik, mohon tunggu 2 sampai 4 hari kerja setelah pembayaran dikonfirmasi. Kami memverifikasi pembayaran, memeriksa kualitas, dan mengemas pesananmu. Resi dikirim lewat email.</p></details>
    <details><summary>Apakah ada pengiriman internasional?</summary><p>Saat ini pengiriman hanya tersedia untuk seluruh Indonesia.</p></details>
    <details><summary>Bagaimana kebijakan pengembalian?</summary><p>Hubungi tim kami dalam 7 hari setelah barang diterima dengan foto kondisi produk.</p></details>
  </div>
</section>

<section class="sec"><h2>Gabung A-List Rewards</h2>
  <p style="text-align:center;color:var(--mut)">Dapatkan kabar produk baru dan diskon.</p>
  <form class="nl" onsubmit="event.preventDefault();alert('Terima kasih sudah berlangganan');this.reset()">
    <input type="email" required placeholder="Email kamu"><button class="btn p" type="submit">Berlangganan</button>
  </form>
</section>
