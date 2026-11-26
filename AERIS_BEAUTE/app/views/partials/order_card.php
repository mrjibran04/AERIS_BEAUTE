<?php
/** @var array $o */
$steps = ['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
$order = array_keys($steps);
$idx = array_search($o['status_pesanan'], $order, true);
?>
<div class="box">
  <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:6px">
    <b><?= e($o['no_pesanan']) ?></b>
    <span class="tag"><?= $steps[$o['status_pesanan']] ?? $o['status_pesanan'] ?></span>
  </div>
  <small style="color:var(--mut)"><?= tgl($o['tanggal_pesanan']) ?> &middot; <?= e(str_replace('_', ' ', $o['metode_pembayaran'])) ?></small>
  <?php if ($idx !== false): ?>
    <div class="steps">
      <?php foreach ($steps as $k => $label): ?><span class="<?= array_search($k, $order, true) <= $idx ? 'on' : '' ?>"><?= $label ?></span><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php foreach ($o['items'] as $it): ?>
    <p style="margin:4px 0"><?= $it['kuantitas'] ?>&times; <?= e($it['nama_varian']) ?> <span style="float:right"><?= rp($it['subtotal']) ?></span></p>
  <?php endforeach; ?>
  <hr style="border:0;border-top:1px solid var(--line)">
  <p style="margin:4px 0">Ongkir <?= rp($o['ongkir']) ?> &middot; <b>Total <?= rp($o['total_bayar']) ?></b></p>
  <p style="margin:4px 0;color:var(--mut);font-size:13px">Dikirim ke: <?= e($o['alamat_pengiriman']) ?><?php if ($o['nomor_resi']): ?><br>Resi <?= e($o['kurir']) ?>: <?= e($o['nomor_resi']) ?><?php endif; ?></p>

  <?php if ($o['status_pesanan'] === 'menunggu_pembayaran'): ?>
    <?php if ($o['bukti_transfer']): ?>
      <p style="font-size:13px">Bukti transfer: <?= e($o['bukti_transfer']) ?> (menunggu verifikasi kasir)</p>
    <?php else: ?>
      <form method="post" action="<?= url('akun/riwayat') ?>" enctype="multipart/form-data" style="margin-top:8px">
        <?= csrf_field() ?><input type="hidden" name="pesanan_id" value="<?= $o['id'] ?>">
        <label style="display:inline-block">Unggah bukti transfer<input type="file" name="bukti" accept="image/*,.pdf" required style="max-width:240px"></label>
        <button class="btn s" type="submit">Kirim</button>
      </form>
    <?php endif; ?>
  <?php endif; ?>
</div>
