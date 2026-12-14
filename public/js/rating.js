/* Feelora — penilaian bintang untuk konselor (di Riwayat Akun) */
(function () {
  'use strict';
  const F = window.Feelora;
  document.querySelectorAll('.rate').forEach((box) => {
    const btns = Array.from(box.querySelectorAll('button'));
    let cur = parseInt(box.dataset.stars || '0', 10);
    const paint = (n) => btns.forEach((b, i) => b.classList.toggle('on', i < n));
    paint(cur);
    btns.forEach((b, i) => {
      b.addEventListener('mouseenter', () => paint(i + 1));
      b.addEventListener('click', async () => {
        try {
          await F.api(box.dataset.url, { method: 'POST', body: { type: box.dataset.type, id: parseInt(box.dataset.id, 10), stars: i + 1 } });
          cur = i + 1; box.dataset.stars = String(cur); paint(cur);
          F.toast('Terima kasih atas penilaianmu ⭐');
        } catch (e) { F.toast(e.message, 'error'); paint(cur); }
      });
    });
    box.addEventListener('mouseleave', () => paint(cur));
  });
})();