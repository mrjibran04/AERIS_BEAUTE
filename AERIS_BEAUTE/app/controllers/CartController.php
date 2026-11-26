<?php
class CartController {
  public function index() { view('cart', ['title' => 'Keranjang', 'items' => cart_items()]); }

  public function json() {
    json_out(['html' => cart_drawer_html(), 'count' => cart_count()]);
  }

  public function add() {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $ok = q("SELECT 1 FROM produk WHERE id=? AND status='aktif' AND stok>0", [$id])->fetch();
    if ($ok) { $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty; flash('Ditambahkan ke keranjang.'); }
    else flash('Produk tidak tersedia.');
    if (!empty($_POST['ajax'])) json_out(['html' => cart_drawer_html(), 'count' => cart_count()]);
    redirect_back('belanja');
  }

  public function update() {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 0);
    if ($qty < 1) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id] = $qty;
    if (!empty($_POST['ajax'])) json_out(['html' => cart_drawer_html(), 'count' => cart_count()]);
    redirect('keranjang');
  }

  public function form() {
    need_login();
    $items = cart_items();
    if (!$items) { flash('Keranjangmu masih kosong.'); redirect('keranjang'); }
    global $cfg;
    $u = q("SELECT * FROM pengguna WHERE id=?", [user()['id']])->fetch();
    view('checkout', ['title' => 'Checkout', 'items' => $items, 'kurir_list' => array_keys($cfg['tarif']), 'u' => $u]);
  }

  public function save() {
    check_csrf();
    $u = user();
    if (!$u) redirect('masuk');
    $items = cart_items();
    if (!$items) { flash('Keranjangmu masih kosong.'); redirect('keranjang'); }

    $nama = trim($_POST['nama'] ?? ''); $telp = trim($_POST['telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? ''); $kurir = $_POST['kurir'] ?? '';
    $metode = ($_POST['metode'] ?? '') === 'cod' ? 'cod' : 'transfer_bank';
    global $cfg;
    if (!$nama || !$telp || !$alamat || !isset($cfg['tarif'][$kurir])) {
      flash('Lengkapi data pengiriman dengan benar.'); redirect('checkout');
    }

    $pdo = db(); $pdo->beginTransaction();
    try {
      $belanja = 0; $gram = 0; $baris = [];
      foreach ($items as $it) {
        $p = q("SELECT * FROM produk WHERE id=? AND status='aktif' FOR UPDATE", [$it['id']])->fetch();
        if (!$p || $p['stok'] < $it['qty']) throw new Exception('Stok ' . $it['nama_varian'] . ' tidak mencukupi.');
        $belanja += $p['harga_jual'] * $it['qty'];
        $gram += $p['berat_gram'] * $it['qty'];
        $baris[] = [$p, $it['qty']];
      }
      $ongkir = hitung_ongkir($belanja, $gram, $kurir);
      $tgl = date('Ymd');
      $no = sprintf('ORD-%s-%03d', $tgl, q("SELECT COUNT(*) FROM pesanan WHERE no_pesanan LIKE ?", ["ORD-$tgl-%"])->fetchColumn() + 1);

      q("INSERT INTO pesanan (no_pesanan, pengguna_id, total_belanja, ongkir, total_bayar, metode_pembayaran, kurir,
          nama_penerima, no_telp_penerima, alamat_pengiriman, catatan)
         VALUES (?,?,?,?,?,?,?,?,?,?,?)",
        [$no, $u['id'], $belanja, $ongkir, $belanja + $ongkir, $metode, $kurir, $nama, $telp, $alamat, trim($_POST['catatan'] ?? '') ?: null]);
      $pid = $pdo->lastInsertId();

      foreach ($baris as [$p, $n]) {
        q("INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_varian, kuantitas, harga_satuan, hpp_satuan, subtotal)
           VALUES (?,?,?,?,?,?,?)", [$pid, $p['id'], $p['nama_varian'], $n, $p['harga_jual'], $p['harga_beli'], $p['harga_jual'] * $n]);
        q("UPDATE produk SET stok = stok - ? WHERE id=?", [$n, $p['id']]);
        q("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan)
           VALUES (?,'keluar_penjualan',?,?,?,?,?)", [$p['id'], $n, $p['stok'], $p['stok'] - $n, $no, "Penjualan $no"]);
      }
      $pdo->commit();
    } catch (Exception $ex) {
      $pdo->rollBack(); flash($ex->getMessage()); redirect('keranjang');
    }

    unset($_SESSION['cart']);
    flash("Pesanan $no berhasil dibuat. Unggah bukti transfer di halaman Riwayat Pesanan.");
    redirect('akun/riwayat');
  }
}
