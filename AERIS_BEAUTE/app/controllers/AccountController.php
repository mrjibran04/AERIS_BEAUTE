<?php
class AccountController {
  private function guard() {
    need_login();
    if (in_array(user()['peran'], AuthController::STAFF_ROLES, true)) { redirect('portal'); }
    return q("SELECT * FROM pengguna WHERE id=?", [user()['id']])->fetch();
  }
  private function pesananSaya($uid) {
    $rows = q("SELECT * FROM pesanan WHERE pengguna_id=? ORDER BY id DESC", [$uid])->fetchAll();
    foreach ($rows as &$r) $r['items'] = q("SELECT * FROM detail_pesanan WHERE pesanan_id=?", [$r['id']])->fetchAll();
    return $rows;
  }

  public function ringkasan() {
    $me = $this->guard();
    $orders = $this->pesananSaya($me['id']);
    $belumLunas = array_filter($orders, fn($o) => $o['status_pembayaran'] === 'belum_lunas' && !$o['bukti_transfer']);
    $aktif = array_filter($orders, fn($o) => !in_array($o['status_pesanan'], ['selesai', 'dibatalkan'], true));
    $total = array_sum(array_map(fn($o) => $o['status_pesanan'] !== 'dibatalkan' ? $o['total_bayar'] : 0, $orders));
    view('account/ringkasan', [
      'title' => 'Profil Saya', 'tab' => 'ringkasan', 'me' => $me, 'orders' => $orders,
      'belumLunas' => count($belumLunas), 'aktif' => count($aktif), 'total' => $total, 'cartCount' => cart_count(),
    ]);
  }

  public function riwayat() {
    $me = $this->guard();
    $orders = $this->pesananSaya($me['id']);
    $status = $_GET['status'] ?? '';
    if ($status) $orders = array_values(array_filter($orders, fn($o) => $o['status_pesanan'] === $status));
    view('account/riwayat', ['title' => 'Riwayat Pesanan', 'tab' => 'riwayat', 'me' => $me, 'orders' => $orders, 'statusAktif' => $status, 'cartCount' => cart_count()]);
  }

  public function keranjang() {
    $me = $this->guard();
    view('account/keranjang', ['title' => 'Keranjang', 'tab' => 'keranjang', 'me' => $me, 'items' => cart_items(), 'cartCount' => cart_count()]);
  }

  public function favorit() {
    $me = $this->guard();
    $rows = q("SELECT p.*, k.nama_kategori FROM favorit f
               JOIN produk p ON p.id = f.produk_id JOIN kategori k ON k.id = p.kategori_id
               WHERE f.pengguna_id=? ORDER BY f.id DESC", [$me['id']])->fetchAll();
    view('account/favorit', ['title' => 'Favorit', 'tab' => 'favorit', 'me' => $me, 'rows' => $rows, 'cartCount' => cart_count()]);
  }

  public function unggahBukti() {
    check_csrf();
    $me = $this->guard();
    $pid = (int)($_POST['pesanan_id'] ?? 0);
    $o = q("SELECT * FROM pesanan WHERE id=? AND pengguna_id=?", [$pid, $me['id']])->fetch();
    if (!$o || $o['status_pesanan'] !== 'menunggu_pembayaran' || $o['bukti_transfer']) { flash('Pesanan tidak valid untuk diunggah buktinya.'); redirect('akun/riwayat'); }
    if (empty($_FILES['bukti']['tmp_name']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) { flash('Unggah gagal, pilih file bukti transfer terlebih dahulu.'); redirect('akun/riwayat'); }
    $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) { flash('Format file harus JPG, PNG, atau PDF.'); redirect('akun/riwayat'); }
    $nama = 'bukti_' . $o['no_pesanan'] . '_' . time() . '.' . $ext;
    $tujuan = __DIR__ . '/../../uploads/bukti/' . $nama;
    if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $tujuan)) { flash('Gagal menyimpan file, coba lagi.'); redirect('akun/riwayat'); }
    q("UPDATE pesanan SET bukti_transfer=? WHERE id=?", [$nama, $pid]);
    flash('Bukti transfer terkirim, menunggu verifikasi kasir.');
    redirect('akun/riwayat');
  }

  public function profil() {
    $me = $this->guard();
    view('account/profil', ['title' => 'Profil & Alamat', 'tab' => 'profil', 'me' => $me, 'cartCount' => cart_count()]);
  }

  public function profilSimpan() {
    check_csrf();
    $me = $this->guard();
    $nama = trim($_POST['nama'] ?? ''); if (!$nama) { flash('Nama wajib diisi.'); redirect('akun/profil'); }
    q("UPDATE pengguna SET nama_lengkap=?, no_telp=?, alamat=? WHERE id=?",
      [$nama, trim($_POST['telp'] ?? '') ?: null, trim($_POST['alamat'] ?? '') ?: null, $me['id']]);
    $_SESSION['user']['nama'] = $nama;
    flash('Profil tersimpan.'); redirect('akun/profil');
  }
}
