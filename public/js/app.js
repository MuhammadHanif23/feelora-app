/* Feelora — interaksi umum (vanilla JS, tanpa build) */
(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const csrf = () => (document.querySelector('meta[name=csrf-token]') || {}).content || '';

  /* ---------- helper global ---------- */
  const Feelora = (window.Feelora = {});

  Feelora.toast = function (text, type) {
    let box = $('.toasts');
    if (!box) { box = document.createElement('div'); box.className = 'toasts'; document.body.appendChild(box); }
    const t = document.createElement('div');
    t.className = 'toast ' + (type === 'error' ? 'error' : '');
    t.textContent = text;
    box.appendChild(t);
    setTimeout(() => { t.style.transition = 'all .4s'; t.style.opacity = '0'; t.style.transform = 'translateX(30px)'; setTimeout(() => t.remove(), 400); }, 4200);
  };

  Feelora.api = async function (url, opts) {
    opts = opts || {};
    const res = await fetch(url, {
      method: opts.method || 'GET',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf(),
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: opts.body ? JSON.stringify(opts.body) : undefined,
    });
    let data = null;
    try { data = await res.json(); } catch (e) { /* bukan JSON */ }
    if (!res.ok) {
      const err = new Error((data && (data.message || (data.errors && Object.values(data.errors)[0][0]))) || 'Terjadi kesalahan (' + res.status + ')');
      err.status = res.status;
      throw err;
    }
    return data;
  };

  Feelora.confirm = function (o) {
    return new Promise((resolve) => {
      const back = document.createElement('div');
      back.className = 'modal-back';
      back.innerHTML = '<div class="modal" role="dialog" aria-modal="true"><h3></h3><p></p><div class="acts"><button class="btn btn-ghost btn-sm" data-x="0">Batal</button><button class="btn btn-danger btn-sm" data-x="1"></button></div></div>';
      $('h3', back).textContent = o.title || 'Yakin?';
      $('p', back).textContent = o.text || '';
      $('[data-x="1"]', back).textContent = o.ok || 'Ya, lanjut';
      document.body.appendChild(back);
      requestAnimationFrame(() => back.classList.add('on'));
      const close = (v) => { back.classList.remove('on'); setTimeout(() => back.remove(), 250); document.removeEventListener('keydown', esc); resolve(v); };
      const esc = (e) => { if (e.key === 'Escape') close(false); };
      document.addEventListener('keydown', esc);
      back.addEventListener('click', (e) => { if (e.target === back) close(false); const x = e.target.closest('[data-x]'); if (x) close(x.dataset.x === '1'); });
    });
  };

  /* ---------- tema terang/gelap ---------- */
  $$('[data-theme-toggle]').forEach((b) => b.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem('fl-theme-v2', next); } catch (e) {}
  }));

  /* ---------- suasana hati (mengubah warna situs) ---------- */
  const MOOD_REPLY = {
    senang: 'Senang dengernya! ✨ Simpan momen ini — ceritakan lewat Kotak Surat atau bagikan ke Teman AI.',
    tenang: 'Tenang itu berharga. 🍃 Pertahankan dengan jeda napas singkat, atau ngobrol santai dengan Teman AI.',
    biasa: 'Hari yang biasa juga boleh. 🌤️ Kalau ada yang mengganjal sedikit, kita bisa mulai dari situ.',
    cemas: 'Rasa cemas itu melelahkan. 🌊 Coba latihan napas di bawah, lalu ceritakan ke Teman AI atau Konselor Sebaya.',
    sedih: 'Terima kasih sudah jujur. 💜 Kamu tidak sendirian — Konselor Sebaya siap mendengarkan, kapan pun kamu siap.',
    marah: 'Kesal itu valid. 🔥 Tuangkan dulu semuanya lewat Kotak Surat — tanpa disaring, tanpa nama.',
  };
  const applyMood = (m) => { if (m) document.body.dataset.mood = m; };
  try { applyMood(localStorage.getItem('fl-mood')); } catch (e) {}

  $$('[data-mood-pick]').forEach((btn) => btn.addEventListener('click', async () => {
    const m = btn.dataset.moodPick;
    applyMood(m);
    try { localStorage.setItem('fl-mood', m); } catch (e) {}
    $$('[data-mood-pick]').forEach((b) => b.classList.toggle('on', b === btn));
    const out = $('[data-mood-reply]');
    if (out) { out.style.opacity = 0; setTimeout(() => { out.textContent = MOOD_REPLY[m] || ''; out.style.opacity = 1; }, 180); }
    const url = btn.dataset.save;
    if (url) {
      try { await Feelora.api(url, { method: 'POST', body: { mood: m } }); Feelora.toast('Mood hari ini tersimpan 🌈'); setTimeout(() => location.reload(), 900); }
      catch (e) { Feelora.toast(e.message, 'error'); }
    }
  }));

  /* ---------- kemunculan saat scroll, counter, tilt ---------- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 });
    $$('.reveal').forEach((el) => io.observe(el));
    const co = new IntersectionObserver((es) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      co.unobserve(e.target);
      const end = parseInt(e.target.dataset.count, 10) || 0, t0 = performance.now(), dur = 1400;
      const tick = (t) => { const p = Math.min(1, (t - t0) / dur); e.target.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(tick); };
      requestAnimationFrame(tick);
    }), { threshold: .6 });
    $$('[data-count]').forEach((el) => co.observe(el));
  } else { $$('.reveal').forEach((el) => el.classList.add('in')); }

  $$('.room').forEach((el) => {
    el.addEventListener('mousemove', (e) => {
      const r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      el.style.setProperty('--mx', (x * 100) + '%'); el.style.setProperty('--my', (y * 100) + '%');
      el.style.transform = 'perspective(900px) rotateX(' + ((.5 - y) * 6) + 'deg) rotateY(' + ((x - .5) * 8) + 'deg) translateY(-4px)';
    });
    el.addEventListener('mouseleave', () => { el.style.transform = ''; });
  });

  const art = $('.hero-art');
  if (art) {
    window.addEventListener('mousemove', (e) => {
      const x = (e.clientX / innerWidth - .5) * 2, y = (e.clientY / innerHeight - .5) * 2;
      $$('.float', art).forEach((f, i) => { f.style.translate = (x * (8 + i * 5)) + 'px ' + (y * (8 + i * 5)) + 'px'; });
      const o = $('.orb', art); if (o) o.style.translate = (x * -14) + 'px ' + (y * -14) + 'px';
    }, { passive: true });
  }

  /* marquee: gandakan isi agar mulus */
  $$('.marquee-track').forEach((t) => { t.innerHTML += t.innerHTML; });

  /* roadmap accordion */
  $$('.tl').forEach((el) => el.addEventListener('click', () => el.classList.toggle('open')));
  const first = $('.tl'); if (first) first.classList.add('open');

    /* ---------- Beranda: kembali ke atas + penanda menu aktif saat scroll ---------- */
  $$('[data-home]').forEach((a) => a.addEventListener('click', (e) => {
    if (location.pathname.replace(/\/+$/, '') === a.pathname.replace(/\/+$/, '')) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
      history.replaceState(null, '', a.pathname);
    }
  }));

  const spyItems = $$('.nav-links a[data-spy]')
    .map((a) => ({ a, el: a.dataset.spy === 'top' ? null : document.getElementById(a.dataset.spy) }))
    .filter((it) => it.a.dataset.spy === 'top' || it.el);
  if (document.getElementById('tentang') && spyItems.length) {
    const onSpy = () => {
      let cur = spyItems[0];
      if (window.scrollY > 80) {
        spyItems.forEach((it) => { if (it.el && it.el.getBoundingClientRect().top <= 140) cur = it; });
      }
      spyItems.forEach((it) => it.a.classList.toggle('active', it === cur));
    };
    window.addEventListener('scroll', onSpy, { passive: true });
    onSpy();
  }

  /* ---------- menu mobile ---------- */
  const side = $('.side'), scrim = $('.scrim');
  $$('[data-side-toggle]').forEach((b) => b.addEventListener('click', () => { side && side.classList.toggle('open'); scrim && scrim.classList.toggle('on'); }));
  if (scrim) scrim.addEventListener('click', () => { side.classList.remove('open'); scrim.classList.remove('on'); });
  $$('[data-nav-toggle]').forEach((b) => b.addEventListener('click', () => { const d = $('.nav-drawer'); d && d.classList.toggle('open'); }));
  $$('.nav-drawer a').forEach((a) => a.addEventListener('click', () => $('.nav-drawer').classList.remove('open')));

  /* ---------- latihan napas ---------- */
  const bc = $('[data-breath]');
  if (bc) {
    const circle = $('.breath-circle', bc), label = $('[data-breath-label]', bc), count = $('[data-breath-count]', bc), btn = $('[data-breath-btn]', bc);
    let run = false, timers = [], cycles = 0;
    const step = (cls, text, ms, next) => { circle.className = 'breath-circle ' + cls; label.textContent = text; timers.push(setTimeout(next, ms)); };
    const loop = () => {
      if (!run) return;
      step('in', 'Hirup', 4000, () => step('hold', 'Tahan', 3000, () => step('out', 'Hembus', 6000, () => { cycles++; count.textContent = cycles + ' putaran selesai'; loop(); })));
    };
    btn.addEventListener('click', () => {
      run = !run;
      timers.forEach(clearTimeout); timers = [];
      if (run) { cycles = 0; count.textContent = 'Ikuti lingkaran, pelan saja…'; btn.textContent = 'Berhenti'; loop(); }
      else { circle.className = 'breath-circle'; label.textContent = 'Mulai'; btn.textContent = 'Mulai bernapas'; count.textContent = cycles ? cycles + ' putaran — kerja bagus 💜' : ''; }
    });
  }

  /* ---------- demo lipat surat (landing) ---------- */
  const ld = $('[data-letter-demo]');
  if (ld) {
    const paper = $('.paper', ld), ta = $('textarea', paper), btn = $('[data-letter-send]', ld), note = $('.demo-note', ld), steps = $$('.step', ld);
    const setStep = (n) => steps.forEach((s, i) => s.classList.toggle('on', i <= n));
    btn.addEventListener('click', () => {
      if (ta.value.trim().length < 5) { note.style.color = 'var(--amber)'; note.textContent = 'Tulis dulu sepatah-dua kata ya ✍️'; return; }
      note.style.color = 'var(--mint)'; paper.classList.add('sent'); btn.disabled = true; setStep(0);
      note.textContent = 'Suratmu dilipat & dikirim… ✉️';
      setTimeout(() => { setStep(1); note.textContent = 'Status: Pending — menunggu konselor membaca.'; }, 1400);
      setTimeout(() => { setStep(2); note.textContent = 'Status: Dijawab 💌 (ini hanya simulasi — daftar untuk mengirim surat sungguhan)'; }, 3400);
      setTimeout(() => { paper.classList.remove('sent'); ta.value = ''; btn.disabled = false; setStep(-1); }, 6800);
    });
  }

  /* ---------- isi otomatis akun demo di halaman login ---------- */
  $$('[data-fill]').forEach((b) => b.addEventListener('click', () => {
    const [e, p] = b.dataset.fill.split('|');
    $('#email').value = e; $('#password').value = p;
  }));

  /* ---------- toast dari server ---------- */
  (window.__toasts || []).forEach((t) => Feelora.toast(t.text, t.type));
})();
