<div class="box tw">
  <table><tr><th>No Jurnal</th><th>Tanggal</th><th>Akun</th><th class="n">Debit</th><th class="n">Kredit</th><th>Keterangan</th></tr>
    <?php foreach ($rows as $j): ?>
      <tr>
        <td><?= e($j['no_jurnal']) ?></td><td><?= tgl($j['tanggal']) ?></td>
        <td><?= e($j['kode_akun'] . ' ' . $j['nama_akun']) ?></td>
        <td class="n"><?= $j['debit'] > 0 ? rp($j['debit']) : '' ?></td>
        <td class="n"><?= $j['kredit'] > 0 ? rp($j['kredit']) : '' ?></td>
        <td><?= e($j['keterangan']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" style="color:var(--mut)">Belum ada jurnal.</td></tr><?php endif; ?>
  </table>
</div>
