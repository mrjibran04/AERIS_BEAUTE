<?php
class ShopController {
  private const SEL = "SELECT p.*, k.nama_kategori, k.slug AS kategori_slug
                        FROM produk p JOIN kategori k ON k.id = p.kategori_id
                        WHERE p.status = 'aktif'";

  private function kategoriList() { return q("SELECT * FROM kategori ORDER BY id")->fetchAll(); }
  private function favIds() {
    $u = user();
    if (!$u) return [];
    return array_column(q("SELECT produk_id FROM favorit WHERE pengguna_id=?", [$u['id']])->fetchAll(), 'produk_id');
  }

  public function home() {
    $hero = q(self::SEL . " AND p.kode_produk='AB009'")->fetch();
    $potm = q(self::SEL . " AND p.kode_produk='AB007'")->fetch();
    view('home', ['title' => 'Aeris Beauté', 'hero' => $hero, 'potm' => $potm, 'fav' => $this->favIds()]);
  }

  public function index() {
    $slug = $_GET['kategori'] ?? '';
    $rows = q(self::SEL . ($slug ? " AND k.slug=?" : '') . " ORDER BY p.id", $slug ? [$slug] : [])->fetchAll();
    view('shop', [
      'title' => 'Belanja', 'aktif' => $slug, 'kategori' => $this->kategoriList(), 'rows' => $rows, 'fav' => $this->favIds(),
      'crumb' => $slug
        ? [['Home', url()], ['Semua Kategori', url('belanja')], [array_values(array_filter($this->kategoriList(), fn($k) => $k['slug'] == $slug))[0]['nama_kategori'] ?? 'Kategori', null]]
        : [['Home', url()], ['Semua Kategori', null]],
    ]);
  }

  public function bestSeller() {
    $rows = q(self::SEL . " AND p.is_best_seller=1 ORDER BY p.id")->fetchAll();
    view('shop', [
      'title' => 'Best Seller', 'best' => true, 'rows' => $rows, 'fav' => $this->favIds(),
      'crumb' => [['Home', url()], ['Best Seller', null]],
    ]);
  }

  public function detail($slug) {
    $p = q(self::SEL . " AND p.slug=?", [$slug])->fetch();
    if (!$p) { http_response_code(404); return view('404', ['title' => 'Produk tidak ditemukan']); }
    view('detail', [
      'title' => $p['nama_varian'], 'p' => $p, 'is_fav' => in_array($p['id'], $this->favIds()),
      'crumb' => [['Home', url()], ['Semua Kategori', url('belanja')],
        [$p['nama_kategori'], url('belanja?kategori=' . $p['kategori_slug'])], [$p['nama_varian'], null]],
    ]);
  }

  public function search() {
    $q_ = trim($_GET['q'] ?? '');
    $rows = $q_ ? q(self::SEL . " AND (p.nama_varian LIKE ? OR p.nama_produk LIKE ? OR p.kategori_aroma LIKE ?)
                     ORDER BY p.id", ["%$q_%", "%$q_%", "%$q_%"])->fetchAll() : [];
    view('search', ['title' => 'Hasil pencarian', 'q' => $q_, 'rows' => $rows, 'fav' => $this->favIds()]);
  }

  public function toggleFavorite() {
    check_csrf();
    need_login();
    $pid = (int)($_POST['produk_id'] ?? 0);
    $u = user();
    $exists = q("SELECT 1 FROM favorit WHERE pengguna_id=? AND produk_id=?", [$u['id'], $pid])->fetch();
    if ($exists) q("DELETE FROM favorit WHERE pengguna_id=? AND produk_id=?", [$u['id'], $pid]);
    else q("INSERT INTO favorit (pengguna_id, produk_id) VALUES (?,?)", [$u['id'], $pid]);
    if (!empty($_POST['ajax'])) json_out(['ok' => true, 'favorit' => !$exists]);
    redirect_back('belanja');
  }

  public function page($slug) {
    $pages = [
      'tentang' => ['Our Story', 'tentang'],
      'kontak'  => ['Contact Us', 'kontak'],
      'faq'     => ['FAQ', 'faq'],
      'syarat'  => ['Terms and Conditions', 'syarat'],
      'privasi' => ['Privacy', 'privasi'],
      'lokasi'  => ['Store Locations', 'lokasi'],
    ];
    if (!isset($pages[$slug])) { http_response_code(404); return view('404', ['title' => 'Halaman tidak ditemukan']); }
    [$judul, $view] = $pages[$slug];
    $crumb = $slug === 'lokasi'
      ? [['Home', url()], ['Store Locations', null]]
      : [['Home', url()], ['About Us', null], [$judul, null]];
    view('pages/' . $view, ['title' => $judul, 'crumb' => $crumb]);
  }
}
