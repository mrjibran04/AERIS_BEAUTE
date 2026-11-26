<div class="prof">
  <?php include __DIR__ . '/../partials/account_nav.php'; ?>
  <section>
    <h2>Favorit</h2>
    <?php if ($rows): ?>
      <div class="grid">
        <?php foreach ($rows as $p): ?>
          <div>
            <?php include __DIR__ . '/../partials/card.php'; ?>
            <form method="post" action="<?= url('favorit/toggle') ?>" style="margin-top:6px">
              <?= csrf_field() ?><input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
              <button class="btn s" type="submit">Hapus dari favorit</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>Belum ada favorit. Buka produk dan tekan &ldquo;Simpan&rdquo;.</p>
    <?php endif; ?>
  </section>
</div>
