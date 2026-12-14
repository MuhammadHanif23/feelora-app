@extends('layouts.app')
@section('title', 'Beranda')
@section('heading')Halo, <em class="grad">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</em> 👋@endsection
@section('sub', 'Bagaimana kabarmu hari ini? Semua yang kamu rasakan boleh diceritakan di sini.')

@section('content')
<div class="grid-4">
    <a href="{{ route('student.history', ['tab' => 'surat']) }}" class="card kpi hover">
        <div class="ic"><x-icon name="mail" /></div><b>{{ $repliedLetters }}</b><span>Balasan surat baru</span>
    </a>
    <div class="card kpi"><div class="ic"><x-icon name="clock" /></div><b>{{ $pendingLetters }}</b><span>Surat menunggu (Pending)</span></div>
    <a href="{{ route('student.counselors') }}" class="card kpi hover"><div class="ic"><x-icon name="users" /></div><b>{{ $unreadChats }}</b><span>Pesan konselor belum dibaca</span></a>
    <div class="card kpi"><div class="ic"><x-icon name="heart" /></div><b>{{ $todayMood ? \App\Models\MoodLog::MOODS[$todayMood->mood]['emoji'] : '—' }}</b><span>Mood hari ini</span></div>
</div>

<div class="grid-2" style="margin-top:1.2rem">
    <section class="card mood-card">
        <h2 style="font-family:var(--font-b);font-weight:800;font-size:1.2rem">Check-in suasana hati</h2>
        <p class="muted" style="font-size:.9rem">Pilih satu untuk check-in hari ini. Catatan 7 harimu tampil di bawah.</p>
        <div class="mood-row">
            @foreach (\App\Models\MoodLog::MOODS as $key => $m)
                <button type="button" class="mood-btn {{ $todayMood && $todayMood->mood === $key ? 'on' : '' }}" data-mood-pick="{{ $key }}" data-save="{{ route('student.mood') }}"><span class="e">{{ $m['emoji'] }}</span>{{ $m['label'] }}</button>
            @endforeach
        </div>
        <p class="mood-reply" data-mood-reply style="min-height:2.4rem"></p>
        <div class="week" aria-label="Mood 7 hari terakhir">
            @foreach ($week as $d)
                <div class="col">
                    <span class="em">{{ $d['emoji'] }}</span>
                    <div class="bar {{ $d['score'] ? '' : 'empty' }}" style="height: {{ $d['score'] ? 14 + $d['score'] * 14 : 4 }}%"></div>
                    <small>{{ $d['day'] }}</small>
                </div>
            @endforeach
        </div>
    </section>

    <section class="stack" style="align-content:start">
        <a href="{{ route('student.bot') }}" class="card quick"><span class="e">🤖</span><h3>Ngobrol dengan Teman AI</h3><p>Curhat kapan saja, tanpa antre.</p></a>
        <a href="{{ route('student.counselors') }}" class="card quick"><span class="e">🫶</span><h3>Bicara dengan Konselor Sebaya</h3><p>Pilih konselor, boleh anonim.</p></a>
        <a href="{{ route('student.letter.create') }}" class="card quick"><span class="e">💌</span><h3>Tulis surat curhat</h3><p>Anonim. Balasan muncul di Riwayat Akun.</p></a>
        <a href="{{ route('quiz') }}" class="card quick"><span class="e">📋</span><h3>Cek kondisi mental</h3><p>Kuesioner 30 pertanyaan, hasil langsung.</p></a>
    </section>
</div>

<div class="section-title"><h2>Obrolan terakhir</h2><a href="{{ route('student.history', ['tab' => 'obrolan']) }}" class="muted" style="font-size:.85rem">Semua riwayat →</a></div>
<div class="stack">
    @forelse ($recent as $c)
        <a class="card hist-item hover" href="{{ route($c->type === 'bot' ? 'student.bot' : 'student.counselors', ['c' => $c->id]) }}">
            <span style="font-size:1.5rem">{{ $c->type === 'bot' ? '🤖' : '🫶' }}</span>
            <div class="grow"><div class="t">{{ $c->title }}</div><small>{{ optional($c->last_message_at ?? $c->created_at)->diffForHumans() }}</small></div>
            <span class="tag">{{ $c->type === 'bot' ? 'Teman AI' : 'Konselor' }}</span>
        </a>
    @empty
        <div class="card empty"><div class="e">🌿</div>Belum ada obrolan. Mulai dari yang paling nyaman buatmu.</div>
    @endforelse
</div>
@endsection
