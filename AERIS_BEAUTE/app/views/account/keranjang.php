<div class="prof">
  <?php include __DIR__ . '/../partials/account_nav.php'; ?>
  <section>
    <h2>Keranjang</h2>
    <?php if (!$items): ?>
      <p>Keranjangmu kosong. <a href="<?= url('belanja') ?>">Mulai belanja</a></p>
    <?php else: $sub = 0; ?>
      <?php foreach ($items as $r): $sub += $r['harga_jual'] * $r['qty']; ?>
        <div class="di" style="border-bottom:1px solid var(--line)">
          <img src="<?= e(product_image($r)) ?>" class="dimg" alt="<?= e($r['nama_varian']) ?>">
          <div class="dg">
            <div class="dn"><span><?= e($r['nama_varian']) ?></span><span><?= rp($r['harga_jual']) ?></span></div>
            <form method="post" action="<?= url('keranjang/ubah') ?>" data-cart-form style="margin-top:8px">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
              <div class="q"><button type="submit" name="qty" value="<?= max(0, $r['qty'] - 1) ?>">&minus;</button><span><?= $r['qty'] ?></span><button type="submit" name="qty" value="<?= min($r['stok'], $r['qty'] + 1) ?>">+</button></div>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
      <p style="margin-top:14px"><b>Subtotal <?= rp($sub) ?></b></p>
      <a class="btn p" href="<?= url('checkout') ?>">Lanjut ke checkout</a>
    <?php endif; ?>
  </section>
</div>
