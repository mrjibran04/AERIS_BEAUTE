<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title ?? 'Aeris Beauté') ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Jost:wght@400;500;600&display=swap">
<link rel="stylesheet" href="<?= url('css/base/variables.css') ?>">
<link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
<script>window.APP_BASE = <?= json_encode(rtrim(url(''), '/')) ?>;</script>
<div class="tick"><span>Pengiriman gratis min. belanja Rp 150.000 &bull; Gratis pouch tali min. pembelian Rp 199.000 &bull; Gratis monogram untuk setiap Coco Vanity Bag</span></div>

<?php $aboutLinks = '<a href="' . url('halaman/tentang') . '">Our Story</a><a href="' . url('halaman/kontak') . '">Contact Us</a><a href="' . url('halaman/faq') . '">FAQ</a><a href="' . url('halaman/syarat') . '">Terms and Conditions</a><a href="' . url('halaman/privasi') . '">Privacy</a>'; ?>
<header class="sh">
  <div class="hl">
    <div class="dd mega">
      <button class="ib" onclick="toggleMenu(this)" aria-expanded="false" aria-label="Menu Belanja">
        <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" stroke-width="1.7" stroke-linecap="round"/></svg>
      </button>
      <div class="dm mega"><div class="dc"><div class="mg">
        <div><h4>Semua Kategori</h4>
          <a href="<?= url('belanja') ?>">Semua Kategori</a>
          <a href="<?= url('belanja?kategori=brush-set') ?>">Brush Set</a>
          <a href="<?= url('belanja?kategori=bar-soap') ?>">Bar Soap</a>
          <a href="<?= url('belanja?kategori=makeup-bag') ?>">Makeup Bag</a>
          <a href="<?= url('belanja?kategori=special-event') ?>">Special Event</a>
        </div>
        <div><h4>Temukan</h4>
          <a href="<?= url('belanja/best-seller') ?>">Best Seller</a>
          <a href="<?= url('halaman/lokasi') ?>">Store Locations</a>
        </div>
        <div class="mo"><h4>About Us</h4><?= $aboutLinks ?></div>
      </div></div></div>
    </div>
  </div>
  <a class="logo" href="<?= url() ?>">AERIS</a>
  <div class="hr">
    <div class="dd ab">
      <button class="ib" onclick="toggleMenu(this)" aria-expanded="false">About Us <span style="font-size:10px">&#9662;</span></button>
      <div class="dm"><div class="dc"><?= $aboutLinks ?></div></div>
    </div>
    <form class="sf" method="get" action="<?= url('cari') ?>">
      <input name="q" type="search" placeholder="Cari produk" value="<?= e($_GET['q'] ?? '') ?>" aria-label="Cari produk">
      <button type="submit" class="ib" onclick="toggleSearch(this,event)" aria-label="Cari">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="1.6"/><path d="M20 20l-4-4" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
    </form>
    <button class="ib" data-cart-open aria-label="Keranjang">
      <svg viewBox="0 0 24 24"><path d="M3 4h2l2.4 10.5h10L20 7H6.2" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
      <span class="cnt" data-cart-count><?= cart_count() ?></span>
    </button>
    <a class="ib" href="<?= url(user() ? 'akun' : 'masuk') ?>" aria-label="<?= user() ? 'Profil' : 'Masuk' ?>">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" stroke-width="1.6"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6" stroke-width="1.6" stroke-linecap="round"/></svg>
    </a>
  </div>
</header>

<?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>

<main><?= $content ?></main>

<footer class="sf2">
  <div><b style="font-family:var(--font-display);font-size:20px;letter-spacing:.2em">AERIS</b><br>Aeris Beauté<br>Kuas, tas, dan perlengkapan<br>untuk keseharianmu.</div>
  <div><b>Belanja</b>
    <a href="<?= url('belanja') ?>">Semua Kategori</a>
    <a href="<?= url('belanja?kategori=makeup-bag') ?>">Makeup Bag</a>
    <a href="<?= url('belanja?kategori=brush-set') ?>">Brush Set</a>
    <a href="<?= url('belanja?kategori=bar-soap') ?>">Bar Soap</a>
  </div>
  <div><b>Bantuan</b>
    <a href="<?= url('halaman/faq') ?>">FAQ</a>
    <a href="<?= url('akun') ?>">Akun</a>
    <a href="<?= url('portal/masuk') ?>">Portal Staf</a>
  </div>
</footer>

<div id="cart-overlay" class="dov"></div>
<aside id="cart-drawer" class="dr" role="dialog" aria-label="Keranjang" aria-hidden="true"><?= cart_drawer_html() ?></aside>

<script src="<?= url('js/app.js') ?>"></script>
</body>
</html>
