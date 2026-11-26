// Toggle dropdown menu (mega menu "Semua Kategori" / "About Us")
function toggleMenu(btn) {
  const dd = btn.parentElement;
  const open = dd.classList.contains('open');
  document.querySelectorAll('.dd.open').forEach(x => x.classList.remove('open'));
  if (!open) dd.classList.add('open');
  btn.setAttribute('aria-expanded', !open);
}
document.addEventListener('click', e => {
  if (!e.target.closest('.dd')) document.querySelectorAll('.dd.open').forEach(x => x.classList.remove('open'));
  if (!e.target.closest('.sf')) document.querySelectorAll('.sf.open').forEach(x => x.classList.remove('open'));
});

// Kolom cari di mobile (ikon jadi kolom input)
function toggleSearch(btn, e) {
  if (innerWidth <= 720 && !btn.form.classList.contains('open')) {
    e.preventDefault();
    btn.form.classList.add('open');
    btn.form.querySelector('input').focus();
  }
}

// ===== Cart drawer (AJAX) =====
const cartDrawer = document.getElementById('cart-drawer');
const cartOverlay = document.getElementById('cart-overlay');

function openCartDrawer() {
  if (!cartDrawer) return;
  cartOverlay.classList.add('on');
  cartDrawer.classList.add('on');
  cartDrawer.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}
function closeCartDrawer() {
  if (!cartDrawer) return;
  cartOverlay.classList.remove('on');
  cartDrawer.classList.remove('on');
  cartDrawer.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}
function renderCartDrawer(html, count) {
  if (cartDrawer) cartDrawer.innerHTML = html;
  document.querySelectorAll('[data-cart-count]').forEach(el => el.textContent = count);
}
async function refreshCartDrawer() {
  try {
    const res = await fetch(window.APP_BASE + '/keranjang/json', { credentials: 'same-origin' });
    const data = await res.json();
    renderCartDrawer(data.html, data.count);
  } catch (e) { /* diamkan: drawer tetap seperti sebelumnya */ }
}

document.addEventListener('click', e => {
  if (e.target.closest('[data-cart-open]')) { e.preventDefault(); openCartDrawer(); }
  if (e.target.closest('[data-cart-close]')) { closeCartDrawer(); }
  if (e.target === cartOverlay) closeCartDrawer();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCartDrawer(); });

// Form tambah/ubah keranjang dikirim lewat AJAX supaya drawer terbuka tanpa reload.
document.addEventListener('submit', async e => {
  const f = e.target;
  if (f.matches('[data-cart-form]')) {
    e.preventDefault();
    const fd = new FormData(f);
    // Sertakan name/value tombol submit yang diklik (misal qty dari tombol +/-),
    // karena FormData(form) saja tidak selalu menyertakannya di semua browser.
    if (e.submitter && e.submitter.name) fd.set(e.submitter.name, e.submitter.value);
    fd.set('ajax', '1');
    try {
      const res = await fetch(f.action, { method: 'POST', body: fd, credentials: 'same-origin' });
      const data = await res.json();
      renderCartDrawer(data.html, data.count);
      openCartDrawer();
    } catch (err) { f.submit(); } // fallback tanpa JS
  }
});
