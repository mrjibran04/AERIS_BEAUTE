<?php
$tabs = [
  ['ringkasan', 'Ringkasan', 'akun'],
  ['riwayat', 'Riwayat Pesanan', 'akun/riwayat'],
  ['keranjang', 'Keranjang (' . $cartCount . ')', 'akun/keranjang'],
  ['favorit', 'Favorit', 'akun/favorit'],
  ['profil', 'Profil & Alamat', 'akun/profil'],
];
?>
<aside class="pnav">
  <div class="av"><?= e(mb_strtoupper(mb_substr($me['nama_lengkap'], 0, 1))) ?></div>
  <b><?= e($me['nama_lengkap']) ?></b>
  <small style="color:var(--mut)"><?= e($me['email']) ?></small>
  <div class="pl">
    <?php foreach ($tabs as [$key, $label, $href]): ?>
      <a href="<?= url($href) ?>" class="<?= $tab === $key ? 'on' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <a class="btn s" href="<?= url('keluar') ?>">Keluar</a>
</aside>
