/* Feelora — mesin obrolan (chatbot AI + konselor sebaya). Polling ringan, tanpa websocket => mudah di-hosting. */
(function () {
  'use strict';
  const root = document.getElementById('chat');
  if (!root) return;
  const F = window.Feelora;
  const cfg = JSON.parse(root.dataset.cfg);
  const $ = (s, r = root) => r.querySelector(s);
  const $$ = (s, r = root) => Array.from(r.querySelectorAll(s));
  const url = (tpl, id) => tpl.replace('__ID__', id);

  const stream = $('#stream'), form = $('#composer'), input = $('#msgInput'), sendBtn = $('#sendBtn');
  const hist = $('.hist'), titleEl = $('#chatTitle'), status = $('#aiStatus');
  let activeId = cfg.activeId, lastTheirs = cfg.lastTheirs || 0, busy = false;

  const scrollDown = () => { if (stream) stream.scrollTop = stream.scrollHeight; };
  scrollDown();

  function addMessage(m, extra) {
    if (!stream) return;
    const empty = $('#chatEmpty'); if (empty) empty.remove();
    const own = m.sender === cfg.own;
    const el = document.createElement('div');
    el.className = 'msg ' + (own ? 'mine' : 'theirs') + (m.urgent && own ? ' urgent' : '') + (extra ? ' ' + extra : '');
    if (m.id) el.dataset.id = m.id;
    const b = document.createElement('div'); b.className = 'bubble';
    if (extra === 'typing') b.innerHTML = '<span class="typing-dots"><i></i><i></i><i></i></span>'; else b.textContent = m.body;
    el.appendChild(b);
    if (m.time) { const t = document.createElement('time'); t.textContent = m.time; el.appendChild(t); }
    stream.appendChild(el);
    if (!own && m.id) lastTheirs = Math.max(lastTheirs, m.id);
    scrollDown();
    return el;
  }

  function setHeaderTitle(t) {
    if (titleEl) titleEl.textContent = t;
    const li = hist && hist.querySelector('li[data-id="' + activeId + '"]');
    if (li) { li.querySelector('.ttl').textContent = t; li.dataset.title = t; }
  }

  async function ensureConversation() {
    if (activeId) return activeId;
    const r = await F.api(cfg.storeUrl, { method: 'POST', body: { type: 'bot' } });
    activeId = r.id;
    history.replaceState(null, '', r.url);
    if (hist) {
      const li = document.createElement('li');
      li.className = 'active'; li.dataset.id = r.id; li.dataset.title = r.title;
      li.innerHTML = '<a href="' + r.url + '"><span class="ttl"></span><small>Baru saja</small></a><div class="acts"><button class="mini-btn" data-act="rename" title="Ganti judul" aria-label="Ganti judul">✎</button><button class="mini-btn del" data-act="delete" title="Hapus" aria-label="Hapus">🗑</button></div>';
      li.querySelector('.ttl').textContent = r.title;
      $$('li', hist).forEach((x) => x.classList.remove('active'));
      hist.prepend(li);
      const none = $('#noHist'); if (none) none.remove();
    }
    if (titleEl) titleEl.textContent = r.title;
    return activeId;
  }

  async function send(text) {
    text = (text || '').trim();
    if (!text || busy) return;
    busy = true; sendBtn.disabled = true;
    try {
      await ensureConversation();
      addMessage({ sender: cfg.own, body: text, time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':') });
      input.value = ''; autosize();
      const typing = cfg.type === 'bot' ? addMessage({ sender: 'bot' }, 'typing') : null;
      let r;
      try { r = await F.api(url(cfg.sendUrl, activeId), { method: 'POST', body: { body: text } }); }
      finally { if (typing) typing.remove(); }
      (r.messages || []).slice(1).forEach((m) => addMessage(m));
      if (r.title) setHeaderTitle(r.title);
      if (status && r.ai_online !== null && r.ai_online !== undefined) {
        status.classList.toggle('off', !r.ai_online);
        status.textContent = r.ai_online ? 'Hermes AI · OpenRouter terhubung' : 'Mode cadangan · AI utama belum terhubung';
      }
    } catch (e) { F.toast(e.message, 'error'); }
    busy = false; sendBtn.disabled = false; input.focus();
  }

  function autosize() { if (!input) return; input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 150) + 'px'; }

  if (form) {
    form.addEventListener('submit', (e) => { e.preventDefault(); send(input.value); });
    input.addEventListener('input', autosize);
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); send(input.value); } });
  }
  $$('[data-sugg]').forEach((b) => b.addEventListener('click', () => send(b.dataset.sugg)));

  /* ---------- pilih konselor ---------- */
  $$('[data-counselor]').forEach((card) => card.addEventListener('click', async () => {
    card.classList.add('busy');
    try {
      const anon = $('#anonToggle');
      const r = await F.api(cfg.storeUrl, { method: 'POST', body: { type: 'konselor', counselor_id: card.dataset.counselor, anonymous: !!(anon && anon.checked) } });
      location.href = r.url;
    } catch (e) { card.classList.remove('busy'); F.toast(e.message, 'error'); }
  }));

  /* ---------- riwayat: ganti judul & hapus ---------- */
  if (hist) hist.addEventListener('click', async (ev) => {
    const btn = ev.target.closest('[data-act]'); if (!btn) return;
    ev.preventDefault(); ev.stopPropagation();
    const li = btn.closest('li'), id = li.dataset.id;

    if (btn.dataset.act === 'rename') {
      if (li.classList.contains('editing')) return;
      li.classList.add('editing');
      const a = $('a', li), old = li.dataset.title || $('.ttl', li).textContent;
      const inp = document.createElement('input'); inp.className = 'rename-input'; inp.value = old; inp.maxLength = 120;
      a.style.display = 'none'; li.insertBefore(inp, a.nextSibling); inp.focus(); inp.select();
      let done = false;
      const finish = async (save) => {
        if (done) return; done = true;
        const v = inp.value.trim();
        inp.remove(); a.style.display = ''; li.classList.remove('editing');
        if (!save || !v || v === old) return;
        try {
          const r = await F.api(url(cfg.renameUrl, id), { method: 'PATCH', body: { title: v } });
          li.dataset.title = r.title; $('.ttl', li).textContent = r.title;
          if (String(id) === String(activeId) && titleEl && cfg.own === 'user') titleEl.textContent = r.title;
          F.toast('Judul diperbarui ✏️');
        } catch (e) { F.toast(e.message, 'error'); }
      };
      inp.addEventListener('keydown', (e) => { if (e.key === 'Enter') finish(true); if (e.key === 'Escape') finish(false); });
      inp.addEventListener('blur', () => finish(true));
    }

    if (btn.dataset.act === 'delete') {
      const ok = await F.confirm({ title: cfg.own === 'user' ? 'Hapus obrolan ini?' : 'Sembunyikan obrolan ini?', text: cfg.deleteText, ok: cfg.own === 'user' ? 'Hapus' : 'Sembunyikan' });
      if (!ok) return;
      try {
        await F.api(url(cfg.deleteUrl, id), { method: 'DELETE' });
        li.style.transition = 'all .3s'; li.style.opacity = 0; li.style.transform = 'translateX(-20px)';
        setTimeout(() => li.remove(), 300);
        F.toast(cfg.own === 'user' ? 'Obrolan dihapus 🗑️' : 'Obrolan disembunyikan');
        if (String(id) === String(activeId)) setTimeout(() => { location.href = cfg.listUrl; }, 450);
      } catch (e) { F.toast(e.message, 'error'); }
    }
  });

  /* ---------- polling pesan masuk ---------- */
  if (cfg.poll) {
    setInterval(async () => {
      if (!activeId || document.hidden || busy) return;
      try {
        const r = await F.api(url(cfg.pollUrl, activeId) + '?after=' + lastTheirs);
        (r.messages || []).forEach((m) => { if (!stream.querySelector('[data-id="' + m.id + '"]')) addMessage(m); });
      } catch (e) { /* diam saja, coba lagi di putaran berikut */ }
    }, 4000);
  }

  $$('[data-hist-toggle]').forEach((b) => b.addEventListener('click', () => $('.chat-side').classList.toggle('open')));
  if (input && activeId) input.focus();
})();
