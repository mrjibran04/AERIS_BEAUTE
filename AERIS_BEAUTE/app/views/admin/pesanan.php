<?php $statusList = ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan']; ?>
<div class="chips">
  <a class="chip <?= !$statusAktif ? 'on' : '' ?>" href="<?= url('portal/pesanan') ?>">Semua</a>
  <?php foreach ($statusList as $s): ?>
    <a class="chip <?= $statusAktif === $s ? 'on' : '' ?>" href="<?= url('portal/pesanan?status=' . $s) ?>"><?= e(ucwords(str_replace('_', ' ', $s))) ?></a>
  <?php endforeach; ?>
</div>
<div class="box tw">
  <table><tr><th>No Pesanan</th><th>Tanggal</th><th>Penerima</th><th class="n">Total</th><th>Status</th><th>Bayar</th></tr>
    <?php foreach ($rows as $o): ?>
      <tr>
        <td><a href="<?= url('portal/pesanan/' . $o['id']) ?>"><?= e($o['no_pesanan']) ?></a></td>
        <td><?= tgl($o['tanggal_pesanan']) ?></td><td><?= e($o['nama_penerima']) ?></td>
        <td class="n"><?= rp($o['total_bayar']) ?></td>
        <td><span class="tag"><?= e(str_replace('_', ' ', $o['status_pesanan'])) ?></span></td>
        <td><?= e(str_replace('_', ' ', $o['status_pembayaran'])) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
