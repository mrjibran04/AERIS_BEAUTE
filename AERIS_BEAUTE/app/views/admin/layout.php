<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Portal Staf') ?> &middot; Aeris</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Jost:wght@400;500;600&display=swap">
<link rel="stylesheet" href="<?= url('css/base/variables.css') ?>">
<link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
<div class="stfwrap">
  <aside class="stfnav">
    <span class="stflogo">AERIS STAF</span>
    <nav>
      <?php foreach ($nav as [$href, $label, $allowed, $current]): ?>
        <a href="<?= url($href) ?>" class="<?= $current ? 'on' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= url('portal/keluar') ?>">Keluar</a>
    </nav>
  </aside>
  <main>
    <p class="mut" style="color:var(--mut);margin:0 0 6px"><?= e(AdminController::RN[user()['peran']] ?? user()['peran']) ?> &middot; <?= e(user()['nama']) ?></p>
    <?php if ($m = flash()): ?><div class="flash" style="border-radius:8px;margin-bottom:14px"><?= e($m) ?></div><?php endif; ?>
    <h1><?= e($title) ?></h1>
    <?= $content ?>
    <p style="color:var(--mut);font-size:13px;margin-top:3rem">Prototipe belajar berdasarkan database_aeris_beaute_revisi.sql. Pembatasan peran di sisi tampilan ini harus tetap dijaga ulang di server (lihat setiap controller) sebelum dipakai produksi.</p>
  </main>
</div>
</body>
</html>
