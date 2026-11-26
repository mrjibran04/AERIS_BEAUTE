<div class="note">Seluruh angka dihitung otomatis dari jurnal yang tercatat (tidak dibatasi periode tertentu).</div>

<h3>Laporan Pemasukan &amp; Pengeluaran</h3>
<div class="stats">
  <div class="box"><span style="color:var(--mut)">Total Pemasukan</span><b><?= rp($totMasuk) ?></b><span style="color:var(--mut)">kas masuk dari seluruh transaksi</span></div>
  <div class="box"><span style="color:var(--mut)">Total Pengeluaran</span><b><?= rp($totKeluar) ?></b><span style="color:var(--mut)">kas keluar untuk beban &amp; operasional</span></div>
  <div class="box"><span style="color:var(--mut)">Arus Kas Bersih</span><b><?= rp($totMasuk - $totKeluar) ?></b><span style="color:var(--mut)">pemasukan dikurangi pengeluaran</span></div>
</div>

<div class="box tw"><b>Rincian Pemasukan</b>
  <table><tr><th>Tanggal</th><th>Keterangan</th><th>Referensi</th><th class="n">Nominal</th></tr>
    <?php foreach ($masuk as $x): ?><tr><td><?= tgl($x['tanggal']) ?></td><td><?= e($x['keterangan']) ?></td><td><?= e($x['referensi_transaksi']) ?></td><td class="n"><?= rp($x['debit']) ?></td></tr><?php endforeach; ?>
    <?php if (!$masuk): ?><tr><td colspan="4" style="color:var(--mut)">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>
<div class="box tw"><b>Rincian Pengeluaran</b>
  <table><tr><th>Tanggal</th><th>Keterangan</th><th>Referensi</th><th class="n">Nominal</th></tr>
    <?php foreach ($keluar as $x): ?><tr><td><?= tgl($x['tanggal']) ?></td><td><?= e($x['keterangan']) ?></td><td><?= e($x['referensi_transaksi']) ?></td><td class="n"><?= rp($x['kredit']) ?></td></tr><?php endforeach; ?>
    <?php if (!$keluar): ?><tr><td colspan="4" style="color:var(--mut)">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>

<h3>Laporan Keuangan (Laba Rugi)</h3>
<div class="box tw">
  <table>
    <tr><td>Pendapatan Penjualan</td><td class="n"><?= rp($pendapatan) ?></td></tr>
    <tr><td>Harga Pokok Penjualan (HPP)</td><td class="n">(<?= rp($hpp) ?>)</td></tr>
    <tr><td><b>Laba Kotor</b></td><td class="n"><b><?= rp($labaKotor) ?></b></td></tr>
    <tr><td>Beban Operasional &amp; Pengiriman</td><td class="n">(<?= rp($bOps) ?>)</td></tr>
    <tr><td>Beban Listrik, Internet, Utilitas</td><td class="n">(<?= rp($bUtil) ?>)</td></tr>
    <tr><td>Beban Promosi dan Iklan</td><td class="n">(<?= rp($bPromo) ?>)</td></tr>
    <tr><td><b>Laba Bersih</b></td><td class="n"><b><?= rp($labaBersih) ?></b></td></tr>
  </table>
</div>
