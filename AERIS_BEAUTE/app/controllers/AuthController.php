<?php
class AuthController {
  const STAFF_ROLES = ['superadmin','gudang','kasir'];

  public function loginForm() { view('login', ['title' => 'Masuk']); }
  public function registerForm() { view('register', ['title' => 'Buat Akun']); }

  public function login() {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $u = q("SELECT * FROM pengguna WHERE email=?", [$email])->fetch();
    if ($u && in_array($u['peran'], self::STAFF_ROLES, true)) {
      flash('Akun staf tidak bisa masuk di sini. Gunakan Portal Staf.'); redirect('masuk');
    }
    if (!$u || !$u['status_aktif'] || !password_verify($_POST['sandi'] ?? '', $u['kata_sandi'])) {
      flash('Email atau kata sandi salah, atau akun nonaktif.'); redirect('masuk');
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama_lengkap'], 'peran' => $u['peran']];
    redirect('akun');
  }

  public function register() {
    check_csrf();
    $nama = trim($_POST['nama'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['sandi'] ?? '';
    if (!$nama || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8) {
      flash('Isi nama, email yang valid, dan kata sandi minimal 8 karakter.'); redirect('daftar');
    }
    if (q("SELECT 1 FROM pengguna WHERE email=?", [$email])->fetch()) { flash('Email sudah terdaftar.'); redirect('daftar'); }
    q("INSERT INTO pengguna (nama_lengkap, email, kata_sandi, no_telp, alamat, peran) VALUES (?,?,?,?,?,'pelanggan')",
      [$nama, $email, password_hash($pw, PASSWORD_DEFAULT), trim($_POST['telp'] ?? '') ?: null, trim($_POST['alamat'] ?? '') ?: null]);
    $uid = db()->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $uid, 'nama' => $nama, 'peran' => 'pelanggan'];
    redirect('akun');
  }

  public function logout() { session_destroy(); session_start(); redirect(''); }
}
