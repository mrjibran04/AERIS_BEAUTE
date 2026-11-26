<?php /** @var array $p perlu: id, slug, nama_varian, nama_produk, harga_jual, stok, gambar; opsional $fav (array id favorit) */ ?>
<div class="pc-wrap" style="position:relative">
  <?php if (user()): ?>
    <form method="post" action="<?= url('favorit/toggle') ?>" style="position:absolute;top:8px;right:8px;z-index:2;margin:0">
      <?= csrf_field() ?><input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
      <button class="favbtn" type="submit" aria-label="Simpan ke favorit">
        <?= (!empty($fav) && in_array($p['id'], $fav)) ? '&hearts;' : '&#9825;' ?>
      </button>
    </form>
  <?php endif; ?>
  <a class="pc" href="<?= url('produk/' . $p['slug']) ?>">
    <div class="art"><img src="<?= e(product_image($p)) ?>" alt="<?= e($p['nama_varian']) ?>" loading="lazy"></div>
    <h3><?= e($p['nama_varian']) ?></h3>
    <div class="pr"><?= e($p['nama_produk']) ?></div>
    <div class="pr"><b><?= rp($p['harga_jual']) ?></b><?= $p['stok'] < 1 ? ' &middot; Habis' : '' ?></div>
  </a>
</div>
