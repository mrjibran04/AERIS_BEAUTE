<?= breadcrumb($crumb) ?>
<div class="pg">
  <h1>Contact Us</h1>
  <p>Butuh bantuan? Hubungi kami. Senin sampai Jumat, pukul 09.00 sampai 18.00 (GMT+7).</p>
  <h3>Partnership Inquiry</h3>
  <form onsubmit="event.preventDefault();alert('Pesan terkirim (demo).');this.reset()">
    <label>Nama<input required></label>
    <label>Telepon<input></label>
    <label>Email<input type="email" required></label>
    <label>Pesan<textarea rows="3" required></textarea></label>
    <button class="btn p" type="submit">Kirim</button>
  </form>
</div>
