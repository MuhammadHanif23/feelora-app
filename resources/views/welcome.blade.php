@extends('layouts.site')
@section('title', 'Feelora')

@section('content')
{{-- ============ BERANDA (HERO) ============ --}}
<section class="hero" id="beranda">
    <div class="container hero-grid">
        <div>
            <span class="chip reveal">🌙 Ruang aman cerita mahasiswa</span>
            <h1 class="reveal" style="--d:.08s">Cerita dulu.<br><em class="grad">Sisanya kita rasakan bersama.</em></h1>
            <p class="lead reveal" style="--d:.16s">Feelora menemanimu lewat <b>Teman AI</b> yang selalu ada, <b>Konselor</b> bergelar yang hangat, dan <b>Kotak Surat</b> anonim — semuanya dalam satu tempat yang tenang.</p>
            <div class="hero-actions reveal" style="--d:.24s">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Lanjut ke dashboard <x-icon name="arrow" /></a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Mulai bercerita <x-icon name="arrow" /></a>
                @endauth
                <a href="{{ route('quiz') }}" class="btn btn-ghost">📋 Cek Kondisi Mental</a>
            </div>
            <div class="reveal" style="--d:.32s">
                <div class="mood-ask">Hari ini kamu merasa…</div>
                <div class="mood-row">
                    @foreach (\App\Models\MoodLog::MOODS as $key => $m)
                        <button type="button" class="mood-btn" data-mood-pick="{{ $key }}"><span class="e">{{ $m['emoji'] }}</span>{{ $m['label'] }}</button>
                    @endforeach
                </div>
                <p class="mood-reply" data-mood-reply>Pilih salah satu — Feelora akan menyapamu sesuai perasaanmu.</p>
            </div>
        </div>

        <div class="hero-art reveal" style="--d:.2s" aria-hidden="true">
            <div class="ring"><b></b></div><div class="ring r2"><b></b></div>
            <div class="orb"></div>
            <div class="float f1"><b>Teman AI</b>Aku dengerin kok. Mau cerita dari mana?</div>
            <div class="float f2"><b>Surat dibalas</b>Status: Dijawab 💌</div>
            <div class="float f3"><span class="typing-dots"><i></i><i></i><i></i></span> Konselor sedang mengetik</div>
        </div>
    </div>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <span>Kamu sudah berusaha cukup keras</span><span>Istirahat itu produktif</span><span>Perasaanmu valid</span><span>Satu hari dalam satu waktu</span><span>Minta tolong itu berani</span><span>Kamu tidak sendirian</span>
    </div>
</div>

{{-- ============ TENTANG (tepat di bawah beranda, tanpa tombol) ============ --}}
<section class="section" id="tentang">
    <div class="container">
        <div class="about-grid">
            <div>
                <span class="eyebrow reveal">Tentang Feelora</span>
                <h2 class="about-title reveal" style="--d:.06s">Ruang kecil untuk <em class="grad">cerita yang terlalu besar</em></h2>
                <p class="about-p reveal" style="--d:.12s">Feelora adalah website layanan konseling untuk mahasiswa. Kami percaya tidak ada yang seharusnya memendam beban sendirian, apalagi saat tugas, skripsi, relasi, dan adaptasi kampus datang bersamaan.</p>
                <p class="about-p reveal" style="--d:.18s">Di sini kamu bisa bercerita lewat tiga jalur: <b>Teman AI</b> yang menjawab kapan saja, <b>Konselor</b> bergelar yang membalas langsung, dan <b>Kotak Surat</b> untuk menulis tanpa nama. Layanan dijalankan oleh tiga peran: mahasiswa sebagai pengguna, konselor sebagai pendamping, dan admin yang menjaga layanan tetap aman.</p>
            </div>

            <div class="av reveal" style="--d:.2s" aria-hidden="true">
                <div class="av-panel">
                    <div class="av-top">
                        <span class="avatar sm" style="--c:var(--mint)">🤖</span>
                        <div><b>Teman AI Feelora</b><small>Siap mendengarkan</small></div>
                    </div>
                    <div class="av-body">
                        <div class="av-b in">Hai! Mau cerita dari mana hari ini?</div>
                        <div class="av-b out">Lagi kewalahan sama skripsi…</div>
                        <div class="av-b in">Terdengar berat. Kamu sudah berusaha keras. Mau kita pecah satu per satu?</div>
                        <div class="av-b in" style="padding:.8rem 1rem"><span class="typing-dots"><i></i><i></i><i></i></span></div>
                    </div>
                </div>
                <div class="float a1"><b>🔒 Anonim by design</b>Konselor hanya melihat kode surat</div>
                <div class="float a2"><b>💌 Surat #A1B2C3</b>Status: Dijawab</div>
                <div class="float a3"><b>🎓 Konselor bergelar</b>Profil & penilaian terbuka</div>
            </div>
        </div>

        <div class="about-block">
            <h3 class="reveal">Empat prinsip di balik setiap fitur</h3>
            <div class="values">
                <article class="card hover reveal"><div class="pic">🕶️</div><h3>Anonim by design</h3><p>Konselor hanya melihat kode surat. Admin pun tidak melihat identitas pengirim di panel pemantauan.</p></article>
                <article class="card hover reveal" style="--d:.07s"><div class="pic">🎓</div><h3>Konselor yang transparan</h3><p>Profil konselor menampilkan gelar, pendidikan, spesialisasi, dan penilaian dari mahasiswa.</p></article>
                <article class="card hover reveal" style="--d:.14s"><div class="pic">🧭</div><h3>AI yang tahu batas</h3><p>Teman AI mendengarkan, tidak mendiagnosis, dan mengarahkanmu ke manusia atau layanan darurat saat ada tanda berisiko.</p></article>
                <article class="card hover reveal" style="--d:.21s"><div class="pic">🗝️</div><h3>Kendali di tanganmu</h3><p>Judul obrolan bisa kamu ganti dan riwayat bisa kamu hapus kapan saja.</p></article>
            </div>
        </div>

        <div class="about-block">
            <h3 class="reveal">Cara kerjanya, dalam 3 langkah</h3>
            <div class="steps">
                <article class="card step-card hover reveal">
                    <span class="n">01</span><span class="si"><x-icon name="users" /></span>
                    <h3>Pilih ruangmu</h3>
                    <p>Teman AI untuk curhat cepat, Konselor untuk berkonsultasi, atau Kotak Surat bila ingin menulis tanpa nama.</p>
                </article>
                <article class="card step-card hover reveal" style="--d:.1s">
                    <span class="n">02</span><span class="si"><x-icon name="send" /></span>
                    <h3>Ceritakan semuanya</h3>
                    <p>Tulis sebebasnya. Pilih mode anonim dan tandai suasana hatimu supaya konselor paham konteksnya.</p>
                </article>
                <article class="card step-card hover reveal" style="--d:.2s">
                    <span class="n">03</span><span class="si"><x-icon name="heart" /></span>
                    <h3>Terima balasan</h3>
                    <p>Suratmu berstatus Pending sampai dijawab, lalu balasannya muncul di Riwayat Akun. Setelah itu kamu bisa menilai konselornya.</p>
                </article>
            </div>
        </div>
    </div>
</section>

{{-- ============ KONSELOR ============ --}}
<section class="section" id="konselor">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Tim Konselor</span>
            <h2>Kenali <em class="grad">konselor kami</em></h2>
            <p>Lihat gelar, pendidikan, spesialisasi, dan rekam jejak mereka sebelum memutuskan untuk bercerita.</p>
        </div>
        <div class="cgrid kgrid">
            @forelse ($counselors as $c)
                @include('partials.counselor-card', ['c' => $c, 'delay' => $loop->index * .08, 'full' => false])
            @empty
                <div class="card empty" style="grid-column:1/-1"><div class="e">🌱</div>Konselor akan segera hadir.</div>
            @endforelse
        </div>
        <p class="center" style="margin-top:2rem"><a href="{{ route('counselors.public') }}" class="btn btn-ghost">Lihat semua konselor <x-icon name="arrow" /></a></p>
    </div>
</section>

{{-- ============ LAYANAN (TIGA RUANG) ============ --}}
<section class="section" id="ruang">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Tiga ruang, satu rumah</span>
            <h2>Pilih cara bercerita yang <em class="grad">paling nyaman</em></h2>
            <p>Kadang butuh teman yang langsung menjawab, kadang butuh konselor yang paham, kadang cukup menulis tanpa nama.</p>
        </div>
        <div class="rooms">
            <article class="card room reveal"><span class="num">01</span>
                <div class="pic">🤖</div><h3>Teman AI</h3>
                <p>Curhat kapan saja, 24 jam. Ditenagai OpenRouter, dengan deteksi kata berisiko.</p>
                <ul><li>Riwayat obrolan tersimpan</li><li>Judul bisa diganti & dihapus</li><li>Selalu ada mode cadangan</li></ul>
            </article>
            <article class="card room reveal" style="--d:.1s"><span class="num">02</span>
                <div class="pic">🎓</div><h3>Konselor</h3>
                <p>Berkonsultasi langsung dengan konselor bergelar. Boleh memakai mode anonim.</p>
                <ul><li>Pilih konselor sesuai spesialisasi</li><li>Pesan masuk hampir real-time</li><li>Nilai konselor setelah sesi</li></ul>
            </article>
            <article class="card room reveal" style="--d:.2s"><span class="num">03</span>
                <div class="pic">💌</div><h3>Kotak Surat Curhat</h3>
                <p>Tulis cerita secara anonim. Konselor membalas dari dashboard mereka, balasannya muncul di riwayat akunmu.</p>
                <ul><li>Status Pending → Dijawab</li><li>Tanpa aplikasi pihak ketiga</li><li>Identitasmu tidak terlihat</li></ul>
            </article>
        </div>
    </div>
</section>

{{-- ============ KOTAK SURAT (DEMO) ============ --}}
<section class="section" id="surat">
    <div class="container letter-stage" data-letter-demo>
        <div class="reveal">
            <div class="paper">
                <small>Kepada: Konselor · dari: Anonim</small>
                <textarea placeholder="Tulis sesuatu yang mengganjal di hatimu… (ini hanya simulasi)" maxlength="300" aria-label="Contoh surat"></textarea>
            </div>
            <div style="margin-top:1.2rem;display:flex;gap:.8rem;align-items:center;flex-wrap:wrap">
                <button type="button" class="btn btn-primary" data-letter-send><x-icon name="send" /> Lipat & kirim</button>
                <span class="faint" style="font-size:.8rem">Tidak disimpan — hanya demo</span>
            </div>
        </div>
        <div class="reveal" style="--d:.12s">
            <span class="eyebrow">Kotak surat curhat</span>
            <h2 style="font-size:clamp(2rem,4vw,3rem);margin:.7rem 0 1rem">Menulis itu <em class="grad">melegakan</em></h2>
            <p class="muted">Suratmu masuk ke database dengan status <b>Pending</b>. Konselor membacanya (tanpa tahu siapa kamu), mengetik balasan, lalu status berubah menjadi <b>Dijawab</b> dan surat balasan muncul di Riwayat Akunmu.</p>
            <div class="flow">
                <span class="step">✍️ Ditulis</span><span class="arrow">→</span>
                <span class="step">⏳ Pending</span><span class="arrow">→</span>
                <span class="step">💌 Dijawab</span>
            </div>
            <div class="demo-note" aria-live="polite"></div>
        </div>
    </div>
</section>

{{-- ============ NAPAS ============ --}}
<section class="section">
    <div class="container breath" data-breath>
        <div class="reveal">
            <span class="eyebrow">Jeda 60 detik</span>
            <h2 style="font-size:clamp(2rem,4vw,3rem);margin:.7rem 0 1rem">Sebelum bercerita, <em class="grad">tarik napas dulu</em></h2>
            <p class="muted">Ikuti ritme lingkaran: hirup 4 detik, tahan 3 detik, hembuskan 6 detik. Teknik sederhana untuk menenangkan tubuh saat pikiran sedang riuh.</p>
            <button type="button" class="btn btn-primary" style="margin-top:1.4rem" data-breath-btn>Mulai bernapas</button>
            <p class="breath-count" data-breath-count></p>
        </div>
        <div class="breath-box reveal" style="--d:.1s">
            <div class="breath-ring"></div>
            <div class="breath-circle"><span data-breath-label>Mulai</span></div>
        </div>
    </div>
</section>

{{-- ============ STATISTIK ============ --}}
<section class="section" id="statistik">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Statistik</span>
            <h2>Feelora <em class="grad">dalam angka</em></h2>
            <p>Angka nyata dari ruang yang sedang tumbuh ini.</p>
        </div>
        <div class="stats" style="margin-top:0">
            <div class="card stat reveal"><b data-count="{{ $stats['students'] }}">0</b><span>Mahasiswa bergabung</span></div>
            <div class="card stat reveal" style="--d:.06s"><b data-count="{{ $stats['counselors'] }}">0</b><span>Konselor aktif</span></div>
            <div class="card stat reveal" style="--d:.12s"><b data-count="{{ $stats['letters'] }}">0</b><span>Surat curhat terkirim</span></div>
            <div class="card stat reveal" style="--d:.18s"><b data-count="{{ $stats['answered'] }}">0</b><span>Surat sudah dibalas</span></div>
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="section" id="faq">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Pertanyaan umum</span><h2>Masih <em class="grad">ragu?</em> Wajar.</h2></div>
        <div class="faq reveal">
            <details><summary>Apakah suratku benar-benar anonim?</summary><p>Konselor hanya melihat kode surat (misalnya #A1B2C3), bukan nama atau emailmu. Admin juga tidak melihat identitas pengirim di panel pemantauan surat.</p></details>
            <details><summary>Siapa yang menjawab: AI atau manusia?</summary><p>Teman AI dijawab oleh AI melalui OpenRouter. Konselor dan Kotak Surat selalu dijawab manusia.</p></details>
            <details><summary>Apakah hasil kuesioner adalah diagnosis?</summary><p>Bukan. Kuesioner adalah alat refleksi diri. Untuk kondisi berat atau darurat, hubungi tenaga kesehatan jiwa atau layanan darurat setempat.</p></details>
            <details><summary>Bisakah riwayat obrolanku dihapus?</summary><p>Bisa. Kamu dapat mengganti judul atau menghapus obrolan Teman AI maupun Konselor kapan saja dari halaman obrolan atau Riwayat Akun.</p></details>
        </div>
    </div>
</section>

<section class="section" style="padding-top:1rem">
    <div class="container"><div class="cta reveal">
        <h2>Ceritamu layak <em class="grad">didengar</em></h2>
        <p class="muted" style="margin-bottom:1.8rem">Gratis untuk mahasiswa. Mulai dari satu kalimat saja.</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-primary">{{ auth()->check() ? 'Buka dashboard' : 'Buat akun sekarang' }} <x-icon name="arrow" /></a>
    </div></div>
</section>
@endsection