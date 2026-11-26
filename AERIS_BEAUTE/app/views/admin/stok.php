<div class="note">Setiap perubahan stok dicatat di mutasi stok dan mengubah stok produk dalam satu aksi.</div>

<?php if (user()['peran'] !== 'kasir'): ?>
<div class="box">
  <b>Tambah produk baru</b>
  <form method="post" action="<?= url('portal/stok/tambah') ?>" class="row" style="margin-top:.6rem">
    <?= csrf_field() ?>
    <input name="nama_varian" placeholder="Nama varian" style="max-width:200px">
    <select name="kategori_id" style="max-width:170px">
      <?php foreach ($kategori as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
    </select>
    <input name="harga_beli" type="number" min="0" placeholder="HPP (Rp)" style="max-width:130px">
    <input name="harga_jual" type="number" min="0" placeholder="Harga jual (Rp)" style="max-width:150px">
    <input name="stok_awal" type="number" min="0" placeholder="Stok awal" style="max-width:110px">
    <input name="stok_minimum" type="number" min="0" placeholder="Stok minimum" value="10" style="max-width:120px">
    <button class="btn" type="submit">Tambah produk</button>
  </form>
</div>
<?php endif; ?>

<form method="get" action="<?= url('portal/stok') ?>" class="row" style="margin:1rem 0">
  <input name="cari" placeholder="Cari nama produk" value="<?= e($cari) ?>" style="max-width:240px">
  <select name="kategori" onchange="this.form.submit()" style="max-width:200px">
    <option value="">Semua kategori</option>
    <?php foreach ($kategori as $k): ?><option value="<?= e($k['nama_kategori']) ?>" <?= $kat === $k['nama_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
  </select>
  <button class="btn s" type="submit">Cari</button>
</form>

<div class="box tw">
  <table><tr><th>Produk</th><th>Kategori</th><th class="n">Stok</th><th class="n">Min</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $p): ?>
      <tr>
        <td><?= e($p['nama_varian']) ?></td><td><?= e($p['nama_kategori']) ?></td>
        <td class="n"><?= $p['stok'] ?></td><td class="n"><?= $p['stok_minimum'] ?></td>
        <td><?= $p['stok'] <= $p['stok_minimum'] ? '<span class="low">Menipis</span>' : '<span class="ok">Aman</span>' ?></td>
        <td>
          <?php if (user()['peran'] !== 'kasir'): ?>
          <form method="post" action="<?= url('portal/stok') ?>" style="display:inline-flex;gap:4px;align-items:center">
            <?= csrf_field() ?><input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
            <input type="number" name="jumlah" min="0" placeholder="jumlah" style="width:80px;margin:0">
            <button class="btn s" name="jenis" value="restock" type="submit">Tambah</button>
            <button class="btn s" name="jenis" value="opname" type="submit">Set hasil hitung</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" style="color:var(--mut)">Tidak ada produk yang cocok.</td></tr><?php endif; ?>
  </table>
</div>

<h3>Riwayat Mutasi</h3>
<div class="box tw">
  <table><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th class="n">Jumlah</th><th class="n">Sebelum</th><th class="n">Sesudah</th><th>Referensi</th></tr>
    <?php foreach ($mutasi as $m): ?>
      <tr><td><?= tgl($m['tanggal']) ?></td><td><?= e($m['nama_varian']) ?></td><td><?= e(str_replace('_', ' ', $m['jenis_mutasi'])) ?></td>
        <td class="n"><?= $m['jumlah'] ?></td><td class="n"><?= $m['stok_sebelum'] ?></td><td class="n"><?= $m['stok_sesudah'] ?></td><td><?= e($m['nomor_referensi']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
