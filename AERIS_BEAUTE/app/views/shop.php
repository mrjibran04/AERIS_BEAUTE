<?php
$judul = !empty($best) ? 'Best Seller' : ($aktif ? '' : 'Semua Kategori');
if (!empty($aktif)) { $found = array_values(array_filter($kategori, fn($k) => $k['slug'] === $aktif)); $judul = $found ? $found[0]['nama_kategori'] : 'Semua Kategori'; }
?>
<?= breadcrumb($crumb) ?>
<h2 style="margin-top:14px;font-size:38px"><?= e($judul) ?></h2>
<?php if (!empty($best)): ?>
  <p style="color:var(--mut);margin-top:-8px">Tiga produk paling banyak dicari pelanggan kami.</p>
<?php else: ?>
  <div class="chips">
    <a class="chip <?= !$aktif ? 'on' : '' ?>" href="<?= url('belanja') ?>">Semua</a>
    <?php foreach ($kategori as $k): ?>
      <a class="chip <?= $aktif === $k['slug'] ? 'on' : '' ?>" href="<?= url('belanja?kategori=' . $k['slug']) ?>"><?= e($k['nama_kategori']) ?></a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<div class="grid">
  <?php foreach ($rows as $p): ?>
    <?php include __DIR__ . '/partials/card.php'; ?>
  <?php endforeach; ?>
  <?php if (!$rows): ?><p style="color:var(--mut)">Belum ada produk di kategori ini.</p><?php endif; ?>
</div>
