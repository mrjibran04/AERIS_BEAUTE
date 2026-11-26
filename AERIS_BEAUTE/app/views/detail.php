<?= breadcrumb($crumb) ?>
<div class="two">
  <div><img src="<?= e(product_image($p)) ?>" alt="<?= e($p['nama_varian']) ?>"></div>
  <div>
    <h1 style="font-size:40px"><?= e($p['nama_varian']) ?></h1>
    <p class="pr" style="font-size:18px"><b><?= rp($p['harga_jual']) ?></b></p>
    <p style="color:var(--mut)">
      <?= e($p['nama_produk']) ?> &middot; <?= e($p['nama_kategori']) ?><br>
      <?php if ($p['kategori_aroma'] !== '-'): ?>Aroma <?= e($p['kategori_aroma']) ?><br><?php endif; ?>
      <?php if ($p['ukuran_isi']): ?>Ukuran: <?= e($p['ukuran_isi']) ?><br><?php endif; ?>
      Asal: Indonesia &middot; Dikirim dari Jakarta Timur<br>
      Stok: <?= $p['stok'] > 0 ? (int)$p['stok'] : 'habis' ?>
    </p>

    <?php if ($p['kode_produk'] === 'AB009'): ?>
      <label>Monogram gratis (maks. 3 huruf, pre-order 7 hari)<input id="mono" maxlength="3" placeholder="Contoh: NP"></label>
    <?php endif; ?>

    <form method="post" action="<?= url('keranjang/tambah') ?>" data-cart-form>
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <div style="display:flex;gap:14px;align-items:center;margin:4px 0 18px">
        <input type="number" name="qty" value="1" min="1" max="<?= max(1, (int)$p['stok']) ?>" style="width:90px;margin:0" <?= $p['stok'] < 1 ? 'disabled' : '' ?>>
        <button class="btn p" type="submit" <?= $p['stok'] < 1 ? 'disabled' : '' ?>>Tambah ke keranjang</button>
      </div>
    </form>

    <?php if (user()): ?>
      <form method="post" action="<?= url('favorit/toggle') ?>">
        <?= csrf_field() ?><input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
        <button class="btn" type="submit"><?= $is_fav ? '&hearts; Favorit' : '&#9825; Simpan' ?></button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php if ($p['tagline'] || $p['deskripsi_panjang']): ?>
<div class="pdesc">
  <h3>Deskripsi</h3>
  <?php if ($p['tagline']): ?><blockquote class="pq">&ldquo;<?= e($p['tagline']) ?>&rdquo;</blockquote><?php endif; ?>
  <?php if ($p['deskripsi_panjang']): ?><p><?= e($p['deskripsi_panjang']) ?></p><?php endif; ?>
  <?php if ($p['keunggulan_1']): ?>
    <h4>Keunggulan Utama</h4>
    <ul>
      <?php foreach (['keunggulan_1', 'keunggulan_2', 'keunggulan_3'] as $k): if ($p[$k]): ?><li><?= e($p[$k]) ?></li><?php endif; endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php endif; ?>
