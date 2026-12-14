@extends('layouts.app')
@section('title', 'Kotak Surat')
@section('heading')Kotak <em class="grad">Surat Curhat</em>@endsection
@section('sub', 'Tulis apa pun secara anonim. Konselor sebaya akan membalasnya.')

@section('content')
<div class="letter-layout">
    <form class="card" method="POST" action="{{ route('student.letter.store') }}" id="letterForm" novalidate>
        @csrf
        <div class="field">
            <label for="subject">Judul surat</label>
            <input id="subject" name="subject" value="{{ old('subject') }}" minlength="3" maxlength="140" required autocomplete="off" placeholder="mis. Aku capek pura-pura baik-baik saja">
            @error('subject')<span class="err">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label id="moodLabel">Perasaanmu saat menulis (opsional)</label>
            <div class="mood-row" role="radiogroup" aria-labelledby="moodLabel">
                @foreach (\App\Models\MoodLog::MOODS as $key => $m)
                    <label class="mood-btn mood-pick">
                        <input type="radio" name="mood" value="{{ $key }}" class="sr" @checked(old('mood') === $key)>
                        <span class="e">{{ $m['emoji'] }}</span>{{ $m['label'] }}
                    </label>
                @endforeach
            </div>
            @error('mood')<span class="err">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="body">Ceritamu</label>
            <textarea id="body" name="body" required minlength="20" maxlength="5000" style="min-height:240px" placeholder="Tulis apa pun yang ingin kamu keluarkan…">{{ old('body') }}</textarea>
            @error('body')<span class="err">{{ $message }}</span>@enderror
            <div class="char-count" id="bodyCount">
                <span>Konselor hanya melihat kode surat, bukan namamu.</span>
                <span><b id="bodyLen">0</b> / 5000 · min. 20</span>
            </div>
        </div>

        <button class="btn btn-primary" id="letterSubmit" type="submit"><x-icon name="send" /> Kirim surat</button>
    </form>

    <aside class="stack">
        <div class="card">
            <h3 class="card-title">Bagaimana alurnya?</h3>
            <div class="flow" style="flex-direction:column;align-items:flex-start;margin-top:0">
                <span class="step on">✍️ Kamu menulis &amp; mengirim</span>
                <span class="step">⏳ Tersimpan, status <b>Pending</b></span>
                <span class="step">🫶 Konselor membaca &amp; membalas</span>
                <span class="step">💌 Status jadi <b>Dijawab</b></span>
            </div>
            <p class="muted" style="font-size:.88rem;margin-top:1rem">Balasan tampil di <a href="{{ route('student.history', ['tab' => 'surat']) }}" class="link-accent">Riwayat Akun</a> — tanpa email atau aplikasi pihak ketiga.</p>
        </div>

        @if ($pending)
            <div class="card"><span class="badge pending">Pending</span> <span class="muted" style="font-size:.9rem">Kamu punya {{ $pending }} surat yang menunggu balasan.</span></div>
        @endif

        <div class="notice">Jika kamu ingin menyakiti diri atau dalam bahaya, jangan menunggu balasan surat — hubungi orang terdekat atau layanan darurat (Kemenkes 119 ext. 8).</div>
    </aside>
</div>

@push('scripts')
<script>
(function () {
  var form = document.getElementById('letterForm');
  if (!form) return;
  var body = document.getElementById('body'), len = document.getElementById('bodyLen'),
      box = document.getElementById('bodyCount'), btn = document.getElementById('letterSubmit');
  function count() {
    var n = body.value.trim().length;
    len.textContent = n;
    box.classList.toggle('ok', n >= 20);
  }
  body.addEventListener('input', count); count();
  // Cegah kirim ganda & beri pesan jika form belum valid
  form.addEventListener('submit', function (e) {
    if (!form.checkValidity()) { e.preventDefault(); form.reportValidity(); return; }
    btn.setAttribute('disabled', 'disabled');
  });
  // Jika halaman dipulihkan dari cache (tombol Back), aktifkan lagi tombolnya
  window.addEventListener('pageshow', function () { btn.removeAttribute('disabled'); });
})();
</script>
@endpush
@endsection
