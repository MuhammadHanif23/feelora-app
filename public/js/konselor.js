/* Feelora — halaman profil konselor: filter spesialisasi + modal profil lengkap */
(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  /* ---------- filter ---------- */
  const chips = $$('.filter-chip');
  const cards = $$('#kGrid .kcard');
  chips.forEach((chip) => chip.addEventListener('click', () => {
    chips.forEach((c) => c.classList.toggle('active', c === chip));
    const f = chip.dataset.filter;
    cards.forEach((card) => {
      const tags = (card.dataset.tags || '').split('|');
      card.style.display = !f || tags.indexOf(f) > -1 ? '' : 'none';
    });
  }));

  /* ---------- modal profil lengkap ---------- */
  function openModal(id) {
    const tpl = document.getElementById(id);
    if (!tpl) return;
    const back = document.createElement('div');
    back.className = 'modal-back';
    back.innerHTML = '<div class="modal wide" role="dialog" aria-modal="true"><button type="button" class="m-x" aria-label="Tutup">×</button></div>';
    back.firstChild.appendChild(tpl.content.cloneNode(true));
    document.body.appendChild(back);
    requestAnimationFrame(() => back.classList.add('on'));
    const close = () => {
      back.classList.remove('on');
      setTimeout(() => back.remove(), 250);
      document.removeEventListener('keydown', esc);
    };
    const esc = (e) => { if (e.key === 'Escape') close(); };
    document.addEventListener('keydown', esc);
    back.addEventListener('click', (e) => {
      if (e.target === back || e.target.closest('.m-x') || e.target.closest('[data-close]')) close();
    });
  }

  document.addEventListener('click', (e) => {
    const o = e.target.closest('[data-open]');
    if (o) { e.preventDefault(); openModal(o.dataset.open); }
  });

  /* tautan langsung dari beranda: /konselor-kami#k-ID */
  if (/^#k-\d+$/.test(location.hash)) {
    const el = $(location.hash);
    if (el) setTimeout(() => { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); el.classList.add('flash'); }, 350);
  }
})();