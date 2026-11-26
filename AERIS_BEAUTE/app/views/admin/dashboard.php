<div class="stats">
  <div class="box"><span style="color:var(--mut)">Pendapatan Penjualan</span><b><?= rp($pendapatan) ?></b><span style="color:var(--mut)">dari jurnal akun 401</span></div>
  <div class="box"><span style="color:var(--mut)">Saldo Kas Bank (102)</span><b><?= rp($saldoKas) ?></b><span style="color:var(--mut)">saldo awal + jurnal</span></div>
  <div class="box"><span style="color:var(--mut)">Menunggu Verifikasi</span><b><?= $menunggu ?></b><span style="color:var(--mut)">bukti transfer masuk</span></div>
  <div class="box"><span style="color:var(--mut)">Perlu Dikirim</span><b><?= $perluKirim ?></b><span style="color:var(--mut)">status diproses</span></div>
</div>

<h3>Ringkasan Persediaan</h3>
<div class="stats">
  <div class="box"><span style="color:var(--mut)">Jumlah SKU</span><b><?= $totalSku ?></b><span style="color:var(--mut)">produk terdaftar</span></div>
  <div class="box"><span style="color:var(--mut)">Total Unit Stok</span><b><?= $totalUnit ?></b><span style="color:var(--mut)">seluruh produk</span></div>
  <div class="box"><span style="color:var(--mut)">Nilai Persediaan</span><b><?= rp($nilaiPersediaan) ?></b><span style="color:var(--mut)">estimasi stok &times; HPP</span></div>
  <div class="box"><span style="color:var(--mut)">Stok Rendah</span><b><?= count($stokRendah) ?></b><span style="color:var(--mut)">produk di bawah minimum</span></div>
</div>

<h3>Stok Rendah</h3>
<div class="box tw">
  <?php if ($stokRendah): ?>
    <table><tr><th>Produk</th><th class="n">Stok</th><th class="n">Minimum</th></tr>
      <?php foreach ($stokRendah as $p): ?>
        <tr><td><?= e($p['nama_varian']) ?></td><td class="n"><?= $p['stok'] ?></td><td class="n"><?= $p['stok_minimum'] ?></td></tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?><p style="margin:0;color:var(--mut)">Semua stok aman.</p><?php endif; ?>
</div>

<h3>Pesanan Terbaru</h3>
<div class="box tw">
  <table><tr><th>No Pesanan</th><th>Tanggal</th><th>Penerima</th><th class="n">Total</th><th>Status</th><th></th></tr>
    <?php foreach ($terbaru as $o): ?>
      <tr><td><?= e($o['no_pesanan']) ?></td><td><?= tgl($o['tanggal_pesanan']) ?></td><td><?= e($o['nama_penerima']) ?></td>
        <td class="n"><?= rp($o['total_bayar']) ?></td><td><span class="tag"><?= e(str_replace('_', ' ', $o['status_pesanan'])) ?></span></td>
        <td><a class="btn s" href="<?= url('portal/pesanan/' . $o['id']) ?>">Buka</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$terbaru): ?><tr><td colspan="6" style="color:var(--mut)">Belum ada pesanan.</td></tr><?php endif; ?>
  </table>
</div>

<div class="box"><b>Perlu tindakan</b>
  <p style="color:var(--mut);margin:.3rem 0 0">
    <?= in_array(user()['peran'], ['superadmin', 'kasir']) ? 'Kasir: verifikasi bukti transfer di menu Pesanan. ' : '' ?>
    <?= in_array(user()['peran'], ['superadmin', 'gudang']) ? 'Gudang: isi nomor resi dan kirim pesanan berstatus diproses, lalu cek stok.' : '' ?>
  </p>
</div>
