<h2 style="margin-top:30px;font-size:38px">Checkout</h2>
<div class="two" style="align-items:start">
  <form method="post" action="<?= url('checkout') ?>">
    <?= csrf_field() ?>
    <label>Nama penerima<input name="nama" required value="<?= e($u['nama_lengkap']) ?>"></label>
    <label>No. telepon<input name="telp" required value="<?= e($u['no_telp']) ?>"></label>
    <label>Alamat pengiriman<textarea name="alamat" required rows="3"><?= e($u['alamat']) ?></textarea></label>
    <label>Kurir<select name="kurir"><?php foreach ($kurir_list as $k): ?><option><?= e($k) ?></option><?php endforeach; ?></select></label>
    <label>Pembayaran<select name="metode"><option value="transfer_bank">Transfer bank</option><option value="cod">COD</option></select></label>
    <label>Catatan<textarea name="catatan" rows="2"></textarea></label>
    <button class="btn p" type="submit">Buat pesanan</button>
  </form>
  <div class="box">
    <h3>Ringkasan</h3>
    <?php $t = 0; foreach ($items as $r): $t += $r['harga_jual'] * $r['qty']; ?>
      <p style="display:flex;justify-content:space-between;margin:4px 0"><span><?= $r['qty'] ?>&times; <?= e($r['nama_varian']) ?></span><span><?= rp($r['harga_jual'] * $r['qty']) ?></span></p>
    <?php endforeach; ?>
    <hr style="border:0;border-top:1px solid var(--line)">
    <p><b>Belanja <?= rp($t) ?></b></p>
    <p style="color:var(--mut);font-size:13px">Ongkir dihitung otomatis berdasarkan berat dan kurir (gratis di atas Rp 150.000).</p>
  </div>
</div>
