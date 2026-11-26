<div class="lg" style="margin:0 -20px">
  <img src="<?= url('img/aeris_login_brush.jpg') ?>" alt="Set kuas Aeris dan pouch merah">
  <div class="lgf"><div class="lgb">
    <small class="lgk">AERIS BEAUTÉ</small>
    <h1>Create Account</h1>
    <p class="lgs">Create an account to track your orders and save your favorite pieces.</p>
    <p class="lgc">Already have an account? <a href="<?= url('masuk') ?>">Sign in</a></p>
    <form method="post" action="<?= url('daftar') ?>">
      <?= csrf_field() ?>
      <input name="nama" required placeholder="Full name" autocomplete="name">
      <input name="email" type="email" required placeholder="Email" autocomplete="username">
      <input name="sandi" type="password" required minlength="8" placeholder="Password (min. 8 characters)" autocomplete="new-password">
      <button class="lgbtn" type="submit">CREATE ACCOUNT</button>
    </form>
    <div class="lgst">Staff? <a href="<?= url('portal/masuk') ?>">Login Portal Staf</a></div>
  </div></div>
</div>
