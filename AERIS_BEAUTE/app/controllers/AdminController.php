<?php
class AdminController {
  const SEMUA = ['superadmin', 'gudang', 'kasir'];
  const RN = ['superadmin' => 'Developer', 'gudang' => 'Gudang', 'kasir' => 'Kasir'];

  public function loginForm() { echo render('staff_login_page', ['title' => 'Portal Staf']); }

  public function login() {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $peran = $_POST['peran'] ?? 'kasir';
    $u = q("SELECT * FROM pengguna WHERE email=?", [$email])->fetch();
    if (!$u || !in_array($u['peran'], AuthController::STAFF_ROLES, true) || !$u['status_aktif']
        || !password_verify($_POST['sandi'] ?? '', $u['kata_sandi'])) {
      flash('Email atau kata sandi salah.'); redirect('portal/masuk');
    }
    if ($u['peran'] !== $peran) {
      flash('Akun ini terdaftar sebagai ' . self::RN[$u['peran']] . ', bukan ' . (self::RN[$peran] ?? $peran) . '.');
      redirect('portal/masuk');
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama_lengkap'], 'peran' => $u['peran']];
    redirect('portal');
  }
  public function logout() { session_destroy(); session_start(); redirect(''); }

  private function sideNav($aktif) {
    $u = user();
    $items = [['portal', 'Dashboard', true], ['portal/pesanan', 'Pesanan', true],
      ['portal/stok', 'Stok', in_array($u['peran'], ['superadmin', 'gudang'])],
      ['portal/jurnal', 'Jurnal', in_array($u['peran'], ['superadmin', 'kasir'])],
      ['portal/laporan', 'Laporan', in_array($u['peran'], ['superadmin', 'kasir'])]];
    return array_map(fn($i) => [$i[0], $i[1], $i[2], $i[0] === $aktif], array_filter($items, fn($i) => $i[2]));
  }

  public function dashboard() {
    need_role(self::SEMUA);
    $pendapatan = (float)q("SELECT COALESCE(-SUM(debit-kredit),0) FROM jurnal_keuangan WHERE kode_akun='401'")->fetchColumn();
    $saldoKas = 20000000 + (float)q("SELECT COALESCE(SUM(debit-kredit),0) FROM jurnal_keuangan WHERE kode_akun='102'")->fetchColumn();
    $menunggu = (int)q("SELECT COUNT(*) FROM pesanan WHERE status_pesanan='menunggu_pembayaran' AND bukti_transfer IS NOT NULL")->fetchColumn();
    $perluKirim = (int)q("SELECT COUNT(*) FROM pesanan WHERE status_pesanan='diproses'")->fetchColumn();
    $totalSku = (int)q("SELECT COUNT(*) FROM produk")->fetchColumn();
    $totalUnit = (int)q("SELECT COALESCE(SUM(stok),0) FROM produk")->fetchColumn();
    $nilaiPersediaan = (float)q("SELECT COALESCE(SUM(stok*harga_beli),0) FROM produk")->fetchColumn();
    $stokRendah = q("SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok")->fetchAll();
    $terbaru = q("SELECT * FROM pesanan ORDER BY id DESC LIMIT 5")->fetchAll();
    view('admin/dashboard', ['title' => 'Dashboard', 'nav' => $this->sideNav('portal'),
      'pendapatan' => $pendapatan, 'saldoKas' => $saldoKas, 'menunggu' => $menunggu, 'perluKirim' => $perluKirim,
      'totalSku' => $totalSku, 'totalUnit' => $totalUnit, 'nilaiPersediaan' => $nilaiPersediaan,
      'stokRendah' => $stokRendah, 'terbaru' => $terbaru]);
  }

  public function pesanan() {
    need_role(self::SEMUA);
    $status = $_GET['status'] ?? '';
    $rows = q("SELECT * FROM pesanan" . ($status ? " WHERE status_pesanan=?" : '') . " ORDER BY id DESC", $status ? [$status] : [])->fetchAll();
    view('admin/pesanan', ['title' => 'Pesanan', 'nav' => $this->sideNav('portal/pesanan'), 'rows' => $rows, 'statusAktif' => $status]);
  }

  public function pesananDetail($id) {
    need_role(self::SEMUA);
    $o = q("SELECT p.*, u.email FROM pesanan p JOIN pengguna u ON u.id = p.pengguna_id WHERE p.id=?", [$id])->fetch();
    if (!$o) redirect('portal/pesanan');
    $items = q("SELECT * FROM detail_pesanan WHERE pesanan_id=?", [$id])->fetchAll();
    view('admin/pesanan_detail', ['title' => $o['no_pesanan'], 'nav' => $this->sideNav('portal/pesanan'), 'o' => $o, 'items' => $items]);
  }

  private function postJurnal($tgl, array $baris, $ref) {
    $d = str_replace('-', '', $tgl);
    $n = (int)q("SELECT COUNT(DISTINCT no_jurnal) FROM jurnal_keuangan WHERE no_jurnal LIKE ?", ["JRN-$d-%"])->fetchColumn() + 1;
    $no = sprintf('JRN-%s-%03d', $d, $n);
    foreach ($baris as $b) {
      [$kode, $debit, $kredit, $ket] = $b;
      q("INSERT INTO jurnal_keuangan (no_jurnal, tanggal, kode_akun, debit, kredit, keterangan, referensi_transaksi, pengguna_id)
         VALUES (?,?,?,?,?,?,?,?)", [$no, $tgl, $kode, $debit, $kredit, $ket, $ref, user()['id']]);
    }
  }

  public function pesananAksi($id) {
    need_role(self::SEMUA);
    check_csrf();
    $o = q("SELECT * FROM pesanan WHERE id=?", [$id])->fetch();
    if (!$o) redirect('portal/pesanan');
    $aksi = $_POST['aksi'] ?? '';
    $u = user();
    $kasir = in_array($u['peran'], ['superadmin', 'kasir'], true);
    $gudang = in_array($u['peran'], ['superadmin', 'gudang'], true);
    $tgl = date('Y-m-d'); $no = $o['no_pesanan'];
    $pdo = db(); $pdo->beginTransaction();
    try {
      if ($aksi === 'lunas' && $kasir && $o['status_pembayaran'] === 'belum_lunas' && $o['status_pesanan'] !== 'dibatalkan') {
        q("UPDATE pesanan SET status_pembayaran='lunas',
           status_pesanan = IF(status_pesanan='menunggu_pembayaran','diproses',status_pesanan) WHERE id=?", [$id]);
        $hpp = (float)q("SELECT COALESCE(SUM(kuantitas*hpp_satuan),0) FROM detail_pesanan WHERE pesanan_id=?", [$id])->fetchColumn();
        $this->postJurnal($tgl, [
          ['102', $o['total_belanja'], 0, "Penerimaan Kas Penjualan Produk $no"],
          ['401', 0, $o['total_belanja'], "Pendapatan Penjualan Produk $no"],
        ], $no);
        $this->postJurnal($tgl, [
          ['501', $hpp, 0, "Pengakuan HPP Beban Pokok Penjualan $no"],
          ['104', 0, $hpp, "Pengurangan Nilai Persediaan Barang Dagangan $no"],
        ], $no);
        if ($o['ongkir'] > 0) $this->postJurnal($tgl, [
          ['102', $o['ongkir'], 0, "Penerimaan Ongkos Kirim $no"],
          ['601', 0, $o['ongkir'], "Beban Pengiriman {$o['kurir']} $no"],
        ], $no);
        flash('Pembayaran dikonfirmasi dan jurnal dicatat.');
      } elseif ($aksi === 'kirim' && $gudang && $o['status_pesanan'] === 'diproses' && trim($_POST['resi'] ?? '')) {
        q("UPDATE pesanan SET status_pesanan='dikirim', nomor_resi=? WHERE id=?", [trim($_POST['resi']), $id]);
        flash('Pesanan dikirim.');
      } elseif ($aksi === 'selesai' && $kasir && $o['status_pesanan'] === 'dikirim') {
        q("UPDATE pesanan SET status_pesanan='selesai' WHERE id=?", [$id]); flash('Pesanan selesai.');
      } elseif ($aksi === 'batal' && $kasir && $o['status_pembayaran'] === 'belum_lunas'
                && in_array($o['status_pesanan'], ['menunggu_pembayaran', 'diproses'], true)) {
        foreach (q("SELECT d.produk_id, d.kuantitas, p.stok FROM detail_pesanan d
                    JOIN produk p ON p.id = d.produk_id WHERE d.pesanan_id=? FOR UPDATE", [$id])->fetchAll() as $d) {
          q("UPDATE produk SET stok = stok + ? WHERE id=?", [$d['kuantitas'], $d['produk_id']]);
          q("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id)
             VALUES (?,'retur_masuk',?,?,?,?,?,?)",
            [$d['produk_id'], $d['kuantitas'], $d['stok'], $d['stok'] + $d['kuantitas'], $no, "Pembatalan $no", $u['id']]);
        }
        q("UPDATE pesanan SET status_pesanan='dibatalkan' WHERE id=?", [$id]);
        flash('Pesanan dibatalkan dan stok dikembalikan.');
      } else flash('Aksi tidak diizinkan untuk status atau peran ini.');
      $pdo->commit();
    } catch (Exception $ex) { $pdo->rollBack(); flash('Gagal: ' . $ex->getMessage()); }
    redirect("portal/pesanan/$id");
  }

  public function stok() {
    need_role(['superadmin', 'gudang']);
    $cari = trim($_GET['cari'] ?? ''); $kat = $_GET['kategori'] ?? '';
    $sql = "SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id = p.kategori_id WHERE 1=1";
    $args = [];
    if ($cari) { $sql .= " AND p.nama_varian LIKE ?"; $args[] = "%$cari%"; }
    if ($kat) { $sql .= " AND k.nama_kategori=?"; $args[] = $kat; }
    $rows = q($sql . " ORDER BY p.id", $args)->fetchAll();
    $kategori = q("SELECT * FROM kategori ORDER BY id")->fetchAll();
    $mutasi = q("SELECT m.*, p.nama_varian FROM mutasi_stok m JOIN produk p ON p.id = m.produk_id ORDER BY m.id DESC LIMIT 50")->fetchAll();
    view('admin/stok', ['title' => 'Stok', 'nav' => $this->sideNav('portal/stok'),
      'rows' => $rows, 'kategori' => $kategori, 'cari' => $cari, 'kat' => $kat, 'mutasi' => $mutasi]);
  }

  public function stokTambahProduk() {
    need_role(['superadmin', 'gudang']);
    check_csrf();
    $nama = trim($_POST['nama_varian'] ?? '');
    $katId = (int)($_POST['kategori_id'] ?? 0);
    $hpp = (float)($_POST['harga_beli'] ?? -1);
    $jual = (float)($_POST['harga_jual'] ?? -1);
    $stok = max(0, (int)($_POST['stok_awal'] ?? 0));
    $min = max(0, (int)($_POST['stok_minimum'] ?? 10));
    if (!$nama || !$katId || $hpp < 0 || $jual < 0) { flash('Lengkapi nama, kategori, HPP, dan harga jual dengan benar.'); redirect('portal/stok'); }

    $kode = 'AB' . str_pad((string)((int)q("SELECT MAX(CAST(SUBSTRING(kode_produk,3) AS UNSIGNED)) FROM produk")->fetchColumn() + 1), 3, '0', STR_PAD_LEFT);
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $nama), '-')) . '-' . strtolower($kode);
    try {
      q("INSERT INTO produk (kategori_id, kode_produk, nama_produk, nama_varian, slug, harga_beli, harga_jual, stok, stok_minimum, gambar, status)
         VALUES (?,?,?,?,?,?,?,?,?,?,'aktif')",
        [$katId, $kode, 'Aeris Beaute', $nama, $slug, $hpp, $jual, $stok, $min, 'default_produk.jpg']);
      $pid = db()->lastInsertId();
      if ($stok > 0) q("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id)
                        VALUES (?,'masuk_restock',?,0,?,?,?,?)", [$pid, $stok, $stok, 'PRODUK-BARU', "Stok awal produk baru $kode", user()['id']]);
      flash("Produk $kode berhasil ditambahkan.");
    } catch (PDOException $ex) { flash('Gagal menyimpan produk (kode mungkin sudah dipakai, coba lagi).'); }
    redirect('portal/stok');
  }

  public function stokMutasi() {
    need_role(['superadmin', 'gudang']);
    check_csrf();
    $id = (int)($_POST['produk_id'] ?? 0);
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    $opname = ($_POST['jenis'] ?? '') === 'opname';
    $pdo = db(); $pdo->beginTransaction();
    try {
      $p = q("SELECT stok FROM produk WHERE id=? FOR UPDATE", [$id])->fetch();
      if (!$p || $jumlah < ($opname ? 0 : 1)) throw new Exception('Data tidak valid.');
      $baru = $opname ? $jumlah : $p['stok'] + $jumlah;
      q("UPDATE produk SET stok=? WHERE id=?", [$baru, $id]);
      q("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id)
         VALUES (?,?,?,?,?,?,?,?)",
        [$id, $opname ? 'penyesuaian_opname' : 'masuk_restock', $baru - $p['stok'], $p['stok'], $baru,
         trim($_POST['ref'] ?? '') ?: null, trim($_POST['ket'] ?? '') ?: null, user()['id']]);
      $pdo->commit(); flash('Stok diperbarui.');
    } catch (Exception $ex) { $pdo->rollBack(); flash($ex->getMessage()); }
    redirect('portal/stok');
  }

  public function jurnal() {
    need_role(['superadmin', 'kasir']);
    $rows = q("SELECT j.*, a.nama_akun FROM jurnal_keuangan j JOIN akun_rekening a ON a.kode_akun = j.kode_akun
               ORDER BY j.id DESC LIMIT 200")->fetchAll();
    view('admin/jurnal', ['title' => 'Jurnal', 'nav' => $this->sideNav('portal/jurnal'), 'rows' => $rows]);
  }

  public function laporan() {
    need_role(['superadmin', 'kasir']);
    $saldo = fn($k) => (float)q("SELECT COALESCE(SUM(debit-kredit),0) FROM jurnal_keuangan WHERE kode_akun=?", [$k])->fetchColumn();
    $kas = q("SELECT * FROM jurnal_keuangan WHERE kode_akun IN ('101','102') ORDER BY tanggal, id")->fetchAll();
    $masuk = array_values(array_filter($kas, fn($x) => $x['debit'] > 0));
    $keluar = array_values(array_filter($kas, fn($x) => $x['kredit'] > 0));
    $totMasuk = array_sum(array_column($masuk, 'debit'));
    $totKeluar = array_sum(array_column($keluar, 'kredit'));
    $pendapatan = -$saldo('401'); $hpp = abs($saldo('501'));
    $bOps = abs($saldo('601')); $bUtil = abs($saldo('602')); $bPromo = abs($saldo('603'));
    $labaKotor = $pendapatan - $hpp; $labaBersih = $labaKotor - ($bOps + $bUtil + $bPromo);
    view('admin/laporan', ['title' => 'Laporan', 'nav' => $this->sideNav('portal/laporan'),
      'masuk' => $masuk, 'keluar' => $keluar, 'totMasuk' => $totMasuk, 'totKeluar' => $totKeluar,
      'pendapatan' => $pendapatan, 'hpp' => $hpp, 'bOps' => $bOps, 'bUtil' => $bUtil, 'bPromo' => $bPromo,
      'labaKotor' => $labaKotor, 'labaBersih' => $labaBersih]);
  }
}
