<div class="box">
  <p><b><?= e($o['no_pesanan']) ?></b> &middot; <?= tgl($o['tanggal_pesanan']) ?> &middot; <?= e($o['email']) ?></p>
  <p><?= e($o['nama_penerima']) ?> (<?= e($o['no_telp_penerima']) ?>)<br>
     <?= nl2br(e($o['alamat_pengiriman'])) ?><br>
     Kurir: <?= e($o['kurir']) ?> &middot; Resi: <?= e($o['nomor_resi'] ?: '-') ?> &middot; Metode: <?= e(str_replace('_', ' ', $o['metode_pembayaran'])) ?>
     <?php if ($o['bukti_transfer']): ?><br>Bukti transfer: <a href="<?= url('uploads/bukti/' . $o['bukti_transfer']) ?>" target="_blank"><?= e($o['bukti_transfer']) ?></a><?php endif; ?>
  </p>
  <?php if ($o['catatan']): ?><p><i><?= e($o['catatan']) ?></i></p><?php endif; ?>
  <div class="tw"><table>
    <?php foreach ($items as $it): ?>
      <tr><td><?= e($it['nama_varian']) ?></td><td><?= $it['kuantitas'] ?>&times;</td><td><?= rp($it['harga_satuan']) ?></td><td class="n"><?= rp($it['subtotal']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <p>Belanja <?= rp($o['total_belanja']) ?> &middot; Ongkir <?= rp($o['ongkir']) ?> &middot; <b>Total <?= rp($o['total_bayar']) ?></b></p>
  <p>Status: <span class="tag"><?= e(str_replace('_', ' ', $o['status_pesanan'])) ?></span> <span class="tag"><?= e(str_replace('_', ' ', $o['status_pembayaran'])) ?></span></p>
</div>

<?php $aksi = fn($nama, $label, $extra = '', $cls = '') => '<form method="post" action="' . url('portal/pesanan/' . $o['id']) . '" style="display:inline-block;margin:0 8px 8px 0">' . csrf_field() . '<input type="hidden" name="aksi" value="' . $nama . '">' . $extra . '<button class="btn ' . $cls . '" type="submit">' . $label . '</button></form>'; ?>
<?php
if ($o['status_pembayaran'] === 'belum_lunas' && $o['status_pesanan'] !== 'dibatalkan') echo $aksi('lunas', 'Konfirmasi Pembayaran Lunas');
if ($o['status_pesanan'] === 'diproses') echo $aksi('kirim', 'Kirim Pesanan', '<input name="resi" placeholder="Nomor resi" required style="width:200px;display:inline-block;margin:0 8px 0 0">');
if ($o['status_pesanan'] === 'dikirim') echo $aksi('selesai', 'Tandai Selesai');
if ($o['status_pembayaran'] === 'belum_lunas' && in_array($o['status_pesanan'], ['menunggu_pembayaran', 'diproses'])) echo $aksi('batal', 'Batalkan Pesanan', '', 'alt');
?>
