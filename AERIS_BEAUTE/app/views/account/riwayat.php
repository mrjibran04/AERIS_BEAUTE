<div class="prof">
  <?php include __DIR__ . '/../partials/account_nav.php'; ?>
  <section>
    <h2>Riwayat Pesanan</h2>
    <?php $statusList = array_unique(array_column($orders, 'status_pesanan')); ?>
    <div class="chips">
      <a class="chip <?= !$statusAktif ? 'on' : '' ?>" href="<?= url('akun/riwayat') ?>">Semua</a>
      <?php foreach ($statusList as $s): ?>
        <a class="chip <?= $statusAktif === $s ? 'on' : '' ?>" href="<?= url('akun/riwayat?status=' . $s) ?>"><?= e(ucwords(str_replace('_', ' ', $s))) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if ($orders): foreach ($orders as $o): include __DIR__ . '/../partials/order_card.php'; endforeach; else: ?>
      <p>Belum ada pesanan. <a href="<?= url('belanja') ?>">Mulai belanja</a></p>
    <?php endif; ?>
  </section>
</div>
