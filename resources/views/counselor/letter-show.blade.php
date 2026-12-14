@extends('layouts.app')
@section('title', 'Surat #'.$letter->code)
@section('heading')Surat <em class="grad">#{{ $letter->code }}</em>@endsection
@section('sub', 'Pengirim anonim — identitasnya tidak ditampilkan kepada konselor.')
@section('actions')<a href="{{ route('counselor.letters') }}" class="btn btn-ghost btn-sm">← Kembali</a>@endsection

@section('content')
<div class="letter-layout alt">
    <article class="card letter-card">
        <header>
            <div>
                <h3>{{ $letter->subject }}</h3>
                <div class="meta"><span>{{ $letter->created_at->translatedFormat('d M Y, H:i') }}</span>@if ($letter->mood)<span>{{ \App\Models\MoodLog::MOODS[$letter->mood]['emoji'] ?? '' }} {{ \App\Models\MoodLog::MOODS[$letter->mood]['label'] ?? '' }}</span>@endif</div>
            </div>
            <div style="display:flex;gap:.4rem">@if ($letter->is_urgent)<span class="badge urgent">Prioritas</span>@endif<span class="badge {{ $letter->status }}">{{ $letter->statusLabel() }}</span></div>
        </header>
        @if ($letter->is_urgent)
            <div class="notice" style="margin-bottom:1rem">Surat ini memuat kata yang berpotensi menunjukkan risiko. Balas dengan hangat, ajak ia menghubungi orang terdekat/layanan profesional, dan dahulukan penanganannya.</div>
        @endif
        <p class="body" style="font-size:1.02rem;color:var(--text)">{{ $letter->body }}</p>
    </article>

    <section class="card">
        @if ($letter->isPending())
            <h3 style="font-family:var(--font-b);font-weight:800;margin-bottom:.9rem">Tulis balasan</h3>
            <form method="POST" action="{{ route('counselor.letters.reply', $letter) }}">
                @csrf
                <div class="field">
                    <textarea name="reply" required minlength="10" maxlength="5000" style="min-height:240px" placeholder="Tulis dengan hangat. Validasi perasaannya, jangan menghakimi, tawarkan langkah kecil.">{{ old('reply') }}</textarea>
                    @error('reply')<span class="err">{{ $message }}</span>@enderror
                </div>
                <button class="btn btn-primary btn-block"><x-icon name="send" /> Kirim balasan & tandai “Dijawab”</button>
            </form>
        @else
            <div class="reply" style="margin-top:0">
                <h4>Balasan terkirim</h4>
                <p>{{ $letter->reply }}</p>
                <div class="sig">— {{ $letter->answeredBy?->name ?? 'Konselor' }} · {{ $letter->answered_at?->translatedFormat('d M Y, H:i') }}</div>
            </div>
        @endif
    </section>
</div>
@endsection
