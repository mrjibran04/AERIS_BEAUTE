<h2 style="margin-top:30px;font-size:38px">Hasil pencarian</h2>
<p style="color:var(--mut)"><?= $q !== '' ? count($rows) . ' produk untuk &ldquo;' . e($q) . '&rdquo;' : 'Ketik kata kunci di kolom pencarian.' ?></p>
<div class="grid">
  <?php foreach ($rows as $p): ?><?php include __DIR__ . '/partials/card.php'; ?><?php endforeach; ?>
</div>
