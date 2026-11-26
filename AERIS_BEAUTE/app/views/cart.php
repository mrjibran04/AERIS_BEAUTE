<h2 style="margin-top:30px;font-size:38px">Keranjang</h2>
<?php if (!$items): ?>
  <p>Keranjangmu masih kosong. <a href="<?= url('belanja') ?>">Mulai belanja</a></p>
<?php else: $total = 0; ?>
  <form method="post" action="<?= url('keranjang/ubah') ?>">
    <?= csrf_field() ?>
    <div class="tw"><table>
      <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="n">Subtotal</th></tr>
      <?php foreach ($items as $r): $total += $r['harga_jual'] * $r['qty']; ?>
        <tr>
          <td><?= e($r['nama_varian']) ?></td>
          <td><?= rp($r['harga_jual']) ?></td>
          <td><input type="number" name="qty_<?= $r['id'] ?>" value="<?= $r['qty'] ?>" min="0" max="<?= $r['stok'] ?>" style="width:80px;margin:0" disabled></td>
          <td class="n"><?= rp($r['harga_jual'] * $r['qty']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table></div>
    <p style="margin-top:14px"><b>Total belanja: <?= rp($total) ?></b> <small style="color:var(--mut)">(ongkir dihitung saat checkout)</small></p>
    <a class="btn p" href="<?= url('checkout') ?>">Checkout</a>
  </form>
  <p style="color:var(--mut);font-size:13px;margin-top:10px">Untuk mengubah jumlah, gunakan tombol &minus;/+ di laci keranjang (ikon troli) agar langsung tersimpan.</p>
<?php endif; ?>
