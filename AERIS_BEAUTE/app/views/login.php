<div class="lg" style="margin:0 -20px">
  <img src="<?= url('img/aeris_login_brush.jpg') ?>" alt="Set kuas Aeris dan pouch merah">
  <div class="lgf"><div class="lgb">
    <small class="lgk">AERIS BEAUTÉ</small>
    <h1>Login</h1>
    <p class="lgs">Sign in to view your orders, rewards, and saved pieces.</p>
    <p class="lgc">Don&rsquo;t have an account? <a href="<?= url('daftar') ?>">Create account</a></p>
    <form method="post" action="<?= url('masuk') ?>">
      <?= csrf_field() ?>
      <input name="email" type="email" required placeholder="Email" autocomplete="username">
      <input name="sandi" type="password" required placeholder="Password" autocomplete="current-password">
      <button class="lgbtn" type="submit">SIGN IN</button>
    </form>
    <div class="lgst">Staff? <a href="<?= url('portal/masuk') ?>">Login Portal Staf</a></div>
  </div></div>
</div>
