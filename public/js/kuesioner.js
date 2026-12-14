/* Feelora — kuesioner refleksi kesehatan mental (berjalan penuh di browser; jawaban tidak dikirim ke server) */
(function () {
  'use strict';
  const root = document.getElementById('quiz');
  if (!root) return;
  const $ = (s) => root.querySelector(s);

  const LIKERT_FREQ = ['Tidak pernah', 'Beberapa hari', 'Lebih dari separuh waktu', 'Hampir setiap hari'];
  const LIKERT_OFTEN = ['Tidak pernah', 'Kadang-kadang', 'Cukup sering', 'Sangat sering'];
  const LIKERT_AGREE = ['Sangat tidak setuju', 'Tidak setuju', 'Setuju', 'Sangat setuju'];

  // type 'yn': risk = jawaban yang menambah skor risiko ('ya' / 'tidak'); w = bobot (0 = hanya informasi)
  const SECTIONS = [
    { id: 'mood', kategori: 'Suasana Hati', title: 'Seperti apa suasana hatimu akhir-akhir ini?',
      desc: 'Pilih seberapa sering hal berikut terjadi dalam 2 minggu terakhir.', type: 'likert', opts: LIKERT_FREQ, weight: 1.2,
      items: [
        'Hatiku terasa murung, hampa, atau kehilangan harapan',
        'Aktivitas yang dulu kusukai terasa hambar',
        'Tubuhku terasa lelah padahal tidak banyak beraktivitas',
        'Aku mengkritik atau menyalahkan diriku dengan keras',
        'Aku sulit memusatkan perhatian saat belajar atau bekerja',
      ] },
    { id: 'anxietas', kategori: 'Kecemasan', title: 'Seberapa sering pikiranmu terasa riuh dan cemas?',
      desc: 'Pilih seberapa sering hal berikut terjadi dalam 2 minggu terakhir.', type: 'likert', opts: LIKERT_FREQ, weight: 1.0,
      items: [
        'Aku merasa tegang, gelisah, atau seperti akan terjadi sesuatu yang buruk',
        'Aku sulit menghentikan pikiran-pikiran yang mengkhawatirkan',
        'Aku khawatir berlebihan tentang nilai, masa depan, atau hubungan',
        'Aku merasakan debar jantung, napas pendek, atau badan menegang tanpa sebab jelas',
        'Aku sulit bersantai meski sedang punya waktu luang',
      ] },
    { id: 'stres', kategori: 'Stres Akademik', title: 'Bagaimana beban kuliahmu terasa?',
      desc: 'Jawab sesuai kondisimu dalam sebulan terakhir.', type: 'likert', opts: LIKERT_OFTEN, weight: 0.9,
      items: [
        'Tugas dan tenggat membuatku merasa kewalahan',
        'Aku kesulitan membagi waktu antara kuliah, tugas, dan kehidupan pribadi',
        'Aku merasa belum cukup baik dibanding harapan dosen, keluarga, atau diriku sendiri',
        'Tidurku terganggu karena memikirkan urusan kuliah',
        'Aku menunda pekerjaan karena takut atau cemas memulainya',
      ] },
    { id: 'sosial', kategori: 'Hubungan Sosial', title: 'Bagaimana kamu merasa terhubung dengan orang lain?',
      desc: 'Pilih yang paling menggambarkan keadaanmu saat ini.', type: 'likert', opts: LIKERT_AGREE, weight: 0.8,
      items: [
        'Aku kesulitan membangun atau menjaga pertemanan',
        'Aku merasa sendirian meski berada di tengah keramaian',
        'Aku merasa ada jarak antara diriku dan orang-orang terdekat',
        'Aku menghindari pertemuan karena takut dinilai orang lain',
        'Aku merasa tidak ada yang benar-benar mengerti perasaanku',
      ] },
    { id: 'fisik', kategori: 'Fisik & Kebiasaan', title: 'Bagaimana kondisi tubuh dan kebiasaan harianmu?',
      desc: 'Keluhan tubuh sering berkaitan dengan kondisi mental.', type: 'yn', weight: 0.8,
      items: [
        { t: 'Aku sering sakit kepala, sakit perut, atau nyeri lain tanpa penyebab medis yang jelas', risk: 'ya', w: 0.8 },
        { t: 'Pola tidurku berantakan (sulit tidur, terlalu banyak tidur, atau tidak nyenyak)', risk: 'ya', w: 1.0 },
        { t: 'Nafsu makanku berubah drastis akhir-akhir ini', risk: 'ya', w: 0.7 },
        { t: 'Aku sulit bangun dan memulai hari', risk: 'ya', w: 0.9 },
        { t: 'Aku berolahraga atau bergerak aktif minimal 2 kali seminggu', risk: 'tidak', w: 0.5 },
      ] },
    { id: 'dukungan', kategori: 'Dukungan & Bantuan', title: 'Satu langkah terakhir',
      desc: 'Jawaban ini membantu kami memberi saran yang paling sesuai.', type: 'yn', weight: 1.0,
      items: [
        { t: 'Aku punya seseorang yang bisa diajak bicara saat ada masalah', risk: 'tidak', w: 0.8 },
        { t: 'Aku pernah terpikir untuk menyakiti diri atau merasa lebih baik tidak ada', risk: 'ya', w: 2.0, critical: true },
        { t: 'Kondisiku sudah mengganggu belajar atau aktivitas sehari-hari', risk: 'ya', w: 1.2 },
        { t: 'Aku pernah berkonsultasi dengan konselor atau psikolog', risk: 'ya', w: 0 },
        { t: 'Aku bersedia mencoba konseling di Feelora', risk: 'ya', w: 0 },
      ] },
  ];

  const LEVELS = [
    { max: 0.25, label: 'Kondisi Baik', emoji: '😊', color: 'var(--mint)',
      desc: 'Kondisi mentalmu saat ini tampak cukup baik. Pertahankan kebiasaan yang membuatmu nyaman dan tetap jaga keseimbangan antara kuliah dan istirahat.' },
    { max: 0.45, label: 'Perlu Perhatian', emoji: '🤔', color: 'var(--amber)',
      desc: 'Ada beberapa hal yang layak diperhatikan. Tidak apa-apa mencari dukungan — ceritakan ke orang tepercaya, Teman AI, atau konselor.' },
    { max: 0.65, label: 'Butuh Dukungan', emoji: '😔', color: 'var(--rose)',
      desc: 'Kamu tampaknya sedang menghadapi beban yang cukup berat. Berbicara dengan konselor sangat dianjurkan.' },
    { max: 1.01, label: 'Perlu Bantuan Segera', emoji: '🆘', color: 'var(--red)',
      desc: 'Kondisimu membutuhkan perhatian lebih. Jangan menunggu — hubungi konselor, orang terdekat, atau layanan kesehatan jiwa sekarang.' },
  ];

  // ---- daftar pertanyaan datar (1 pertanyaan per layar) ----
  const QS = [];
  SECTIONS.forEach((s) => s.items.forEach((it, i) => QS.push({
    s: s, key: s.id + '_' + i,
    text: typeof it === 'string' ? it : it.t,
    critical: !!(it && it.critical),
    likert: s.type === 'likert',
    opts: s.type === 'likert' ? s.opts : ['Ya', 'Tidak'],
  })));
  const TOTAL = QS.length;
  const TONES = ['#7dd3c0', '#91BDE0', '#c4a7f5', '#ff8fa3'];   // tenang → intens
  const SCALES = [0.7, 0.95, 1.15, 1.4];
  let qi = 0, answers = {}, critical = false, lock = false;

  const form = $('#qForm'), prev = $('#qPrev'), next = $('#qNext'), nav = $('#qNav');
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const toast = (m) => { if (window.Feelora) window.Feelora.toast(m, 'error'); };

  // takikan pemisah antarbagian pada garis progress
  (function () {
    let acc = 0, h = '';
    SECTIONS.slice(0, -1).forEach((s) => { acc += s.items.length; h += '<b style="left:' + (acc / TOTAL * 100) + '%"></b>'; });
    $('#qTicks').innerHTML = h;
  })();

  const toneIdx = (q, v) => (q.likert ? v : (v === 0 ? 1 : 2));

  function paintOrb(q, v) {
    const orb = $('#qOrb'); if (!orb) return;
    if (v === undefined) { orb.style.setProperty('--orb-c', TONES[1]); orb.style.setProperty('--s', '0.75'); return; }
    const t = toneIdx(q, v);
    orb.style.setProperty('--orb-c', TONES[t]);
    orb.style.setProperty('--s', SCALES[t]);
  }

  function updateProgress() {
    const n = Object.keys(answers).length;
    $('#qCount').textContent = n + ' / ' + TOTAL;
    $('#qBarFill').style.width = (n / TOTAL * 100) + '%';
    $('#qSec').textContent = QS[qi].s.kategori;
  }

  function render(dir) {
    const q = QS[qi];
    if (!form.firstChild) {
      form.innerHTML = '<div class="q-stage"><div class="q-orb" id="qOrb"></div><div class="q-body" id="qBody"></div></div>';
    }
    const body = $('#qBody');
    const sub = q.critical
      ? 'Pertanyaan ini sensitif. Jawab sejujurnya — tidak ada jawaban yang salah dan jawabanmu tidak disimpan.'
      : q.s.desc;
    const cur = answers[q.key];

    body.innerHTML =
      '<p class="q-no">Pertanyaan ' + (qi + 1) + ' dari ' + TOTAL + '</p>' +
      '<h2>' + esc(q.text) + '</h2><p class="q-sub">' + esc(sub) + '</p>' +
      '<fieldset class="q-opts ' + (q.likert ? 'scale' : 'yn') + '"><legend class="sr">' + esc(q.text) + '</legend>' +
      q.opts.map((o, v) => {
        const lv = q.likert
          ? '<span class="lv">' + [0, 1, 2, 3].map((b) => '<u' + (b <= v ? ' class="on"' : '') + '></u>').join('') + '</span>'
          : '';
        return '<label class="q-opt" style="--c:' + TONES[toneIdx(q, v)] + '">' +
          '<input type="radio" name="q" value="' + v + '"' + (cur === v ? ' checked' : '') + '>' +
          '<span>' + lv + '<em>' + esc(o) + '</em><kbd>' + (v + 1) + '</kbd></span></label>';
      }).join('') + '</fieldset>';

    body.classList.remove('in', 'back'); void body.offsetWidth;
    body.classList.add('in'); if (dir < 0) body.classList.add('back');

    body.querySelectorAll('input').forEach((inp) => inp.addEventListener('click', () => choose(parseInt(inp.value, 10))));

    paintOrb(q, cur);
    prev.disabled = qi === 0;
    next.disabled = cur === undefined;
    next.textContent = qi === TOTAL - 1 ? 'Lihat hasil' : 'Lanjut →';
    updateProgress();
  }

  function scrollTopIfNeeded() {
    if (root.getBoundingClientRect().top < 0) window.scrollTo({ top: root.offsetTop - 80, behavior: 'smooth' });
  }

  function go(d) {
    const n = qi + d;
    if (n < 0) return;
    if (n >= TOTAL) { showResult(); return; }
    qi = n; render(d); scrollTopIfNeeded();
  }

  function choose(v) {
    if (lock) return;
    const q = QS[qi];
    answers[q.key] = v;
    paintOrb(q, v); updateProgress();
    next.disabled = false;
    lock = true;
    setTimeout(() => { lock = false; go(1); }, 450);   // pindah otomatis setelah memilih
  }

  function compute() {
    critical = false;
    const per = {};
    let wsum = 0, rsum = 0;
    SECTIONS.forEach((s) => {
      let r = 0, m = 0;
      s.items.forEach((it, i) => {
        const v = answers[s.id + '_' + i];
        if (s.type === 'likert') { r += v; m += s.opts.length - 1; }
        else {
          if (it.w > 0) { m += it.w; if ((it.risk === 'ya' && v === 0) || (it.risk === 'tidak' && v === 1)) r += it.w; }
          if (it.critical && v === 0) critical = true;
        }
      });
      const pct = m > 0 ? r / m : 0;
      per[s.id] = { pct: pct, label: s.kategori };
      wsum += s.weight; rsum += pct * s.weight;
    });
    return { per: per, pct: rsum / wsum };
  }

  function showResult() {
    const res = compute();
    let idx = LEVELS.findIndex((l) => res.pct <= l.max);
    if (idx < 0) idx = LEVELS.length - 1;
    if (critical && idx < 2) idx = 2; // jawaban berisiko tidak boleh berakhir di kategori "baik"
    const level = LEVELS[idx];
    const score = Math.round((1 - res.pct) * 100); // 100 = paling sejahtera

    $('#rEmoji').textContent = level.emoji;
    $('#rScore').textContent = score;
    $('#rLabel').textContent = level.label;
    $('#rDesc').textContent = level.desc;
    const bar = $('#rBar');
    bar.style.background = level.color;
    bar.style.width = '0%';
    requestAnimationFrame(() => requestAnimationFrame(() => { bar.style.width = score + '%'; }));

    $('#rCats').innerHTML = ['mood', 'anxietas', 'stres', 'sosial'].map((id) => {
      const c = res.per[id]; const v = Math.round((1 - c.pct) * 100);
      const cls = v > 60 ? 'good' : v > 40 ? 'mid' : 'low';
      return '<div class="q-catbox"><strong class="' + cls + '">' + v + '</strong><small>' + esc(c.label) + '</small></div>';
    }).join('');

    form.hidden = true; nav.hidden = true; $('.q-progress').hidden = true;
    $('#qResult').hidden = false;
    window.scrollTo({ top: root.offsetTop - 80, behavior: 'smooth' });
  }

  next.addEventListener('click', () => {
    if (answers[QS[qi].key] === undefined) { toast('Pilih salah satu jawaban dulu ya.'); return; }
    if (!lock) go(1);
  });
  prev.addEventListener('click', () => { if (!lock) go(-1); });

  $('#qRetry').addEventListener('click', () => {
    answers = {}; qi = 0; critical = false; lock = false;
    form.innerHTML = '';
    $('#qResult').hidden = true; form.hidden = false; nav.hidden = false; $('.q-progress').hidden = false;
    render(1);
    window.scrollTo({ top: root.offsetTop - 80, behavior: 'smooth' });
  });

  // pintasan keyboard: 1–4 untuk memilih, Y / T untuk Ya / Tidak
  document.addEventListener('keydown', (e) => {
    if (form.hidden || e.ctrlKey || e.metaKey || e.altKey) return;
    const t = e.target;
    if (/^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName) && t.type !== 'radio') return;
    const q = QS[qi]; const k = e.key.toLowerCase(); let v = -1;
    if (k >= '1' && k <= String(q.opts.length)) v = parseInt(k, 10) - 1;
    else if (!q.likert && k === 'y') v = 0;
    else if (!q.likert && k === 't') v = 1;
    if (v < 0) return;
    const inp = form.querySelectorAll('input')[v];
    if (inp && !lock) { inp.checked = true; choose(v); }
  });

  render(1);
})();