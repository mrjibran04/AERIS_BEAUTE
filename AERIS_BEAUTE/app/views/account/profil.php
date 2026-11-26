<div class="prof">
  <?php include __DIR__ . '/../partials/account_nav.php'; ?>
  <section>
    <h2>Profil & Alamat</h2>
    <form method="post" action="<?= url('akun/profil') ?>" style="max-width:460px">
      <?= csrf_field() ?>
      <label>Nama<input name="nama" required value="<?= e($me['nama_lengkap']) ?>"></label>
      <label>Email<input value="<?= e($me['email']) ?>" disabled></label>
      <label>No. telepon<input name="telp" value="<?= e($me['no_telp']) ?>"></label>
      <label>Alamat utama<textarea name="alamat" rows="3"><?= e($me['alamat']) ?></textarea></label>
      <button class="btn p" type="submit">Simpan</button>
    </form>
  </section>
</div>
