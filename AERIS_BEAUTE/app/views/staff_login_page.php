<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portal Staf &middot; Aeris</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Jost:wght@400;500&display=swap">
<link rel="stylesheet" href="<?= url('css/base/variables.css') ?>">
<link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
<div class="slogin" style="background-image:url('<?= url('img/aeris_staff_wood_bg.jpg') ?>')">
  <div class="ov"></div>
  <div class="sbox">
    <div class="slogo">AERIS</div>
    <div class="ssub">Portal Staf</div>

    <?php $peranInfo = [
      'kasir' => 'Verifikasi pembayaran dan lihat jurnal keuangan.',
      'gudang' => 'Kirim pesanan dan kelola stok.',
      'superadmin' => 'Akses penuh ke seluruh menu portal.',
    ]; $peranLabel = ['kasir' => 'Kasir', 'gudang' => 'Gudang', 'superadmin' => 'Developer']; ?>

    <form method="post" action="<?= url('portal/masuk') ?>" id="staffForm">
      <?= csrf_field() ?>
      <div class="roles" role="tablist">
        <?php foreach (['kasir', 'gudang', 'superadmin'] as $r): ?>
          <button type="button" class="rl <?= $r === 'kasir' ? 'on' : '' ?>" data-role="<?= $r ?>"><?= $peranLabel[$r] ?></button>
        <?php endforeach; ?>
      </div>
      <input type="hidden" name="peran" id="peranInput" value="kasir">
      <p class="rh" id="roleHint"><?= $peranInfo['kasir'] ?></p>
      <label for="email">Email staf</label>
      <input id="email" name="email" type="email" required autocomplete="username">
      <label for="sandi">Kata sandi</label>
      <input id="sandi" name="sandi" type="password" required autocomplete="current-password">
      <?php if ($m = flash()): ?><p class="serr"><?= e($m) ?></p><?php else: ?><p class="serr"></p><?php endif; ?>
      <button class="sbtn" type="submit" id="submitBtn">Masuk sebagai Kasir</button>
    </form>
    <p class="snote">Demo: kasir@, gudang@, atau admin@aerisbeaute.id dengan sandi password123.</p>
    <a class="sback" href="<?= url() ?>">Kembali ke toko</a>
  </div>
</div>
<script>
const info = <?= json_encode($peranInfo) ?>;
const label = <?= json_encode($peranLabel) ?>;
document.querySelectorAll('.rl').forEach(btn => btn.addEventListener('click', () => {
  document.querySelectorAll('.rl').forEach(b => b.classList.remove('on'));
  btn.classList.add('on');
  const r = btn.dataset.role;
  document.getElementById('peranInput').value = r;
  document.getElementById('roleHint').textContent = info[r];
  document.getElementById('submitBtn').textContent = 'Masuk sebagai ' + label[r];
}));
</script>
</body>
</html>
