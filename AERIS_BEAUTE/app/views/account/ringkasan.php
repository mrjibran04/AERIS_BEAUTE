<div class="prof">
  <?php include __DIR__ . '/../partials/account_nav.php'; ?>
  <section>
    <h2>Halo, <?= e($me['nama_lengkap']) ?></h2>
    <div class="stats">
      <div class="box"><b><?= count($orders) ?></b><span style="color:var(--mut)">Total pesanan</span></div>
      <div class="box"><b><?= $aktif ?></b><span style="color:var(--mut)">Pesanan berjalan</span></div>
      <div class="box"><b><?= rp($total) ?></b><span style="color:var(--mut)">Total belanja</span></div>
      <div class="box"><b><?= $cartCount ?></b><span style="color:var(--mut)">Item di keranjang</span></div>
    </div>
    <?php if ($belumLunas): ?>
      <div class="box">Ada <?= $belumLunas ?> pesanan yang menunggu bukti transfer. <a href="<?= url('akun/riwayat') ?>">Lihat pesanan</a></div>
    <?php endif; ?>
    <h3 style="font-size:24px;margin:10px 0">Pesanan terakhir</h3>
    <?php if ($orders): $o = $orders[0]; include __DIR__ . '/../partials/order_card.php'; else: ?>
      <p>Belum ada pesanan. <a href="<?= url('belanja') ?>">Mulai belanja</a></p>
    <?php endif; ?>
  </section>
</div>
