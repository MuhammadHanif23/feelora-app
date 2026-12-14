@extends('layouts.app')
@section('title', 'Surat Masuk')
@section('heading')Surat <em class="grad">masuk</em>@endsection
@section('sub', 'Baca dan balas surat curhat. Pengirimnya anonim.')

@section('content')
<nav class="tabs">
    <a href="?status=pending" class="{{ $status === 'pending' ? 'on' : '' }}">⏳ Pending ({{ $counts['pending'] }})</a>
    <a href="?status=dijawab" class="{{ $status === 'dijawab' ? 'on' : '' }}">💌 Dijawab ({{ $counts['dijawab'] }})</a>
    <a href="?status=semua" class="{{ $status === 'semua' ? 'on' : '' }}">Semua ({{ $counts['semua'] }})</a>
</nav>
<div class="stack">
    @forelse ($letters as $l)
        <a href="{{ route('counselor.letters.show', $l) }}" class="card letter-card hover" style="display:block">
            <header>
                <div>
                    <h3>{{ $l->subject }}</h3>
                    <div class="meta"><span>#{{ $l->code }}</span><span>{{ $l->created_at->translatedFormat('d M Y, H:i') }}</span>@if ($l->mood)<span>{{ \App\Models\MoodLog::MOODS[$l->mood]['emoji'] ?? '' }} {{ \App\Models\MoodLog::MOODS[$l->mood]['label'] ?? '' }}</span>@endif</div>
                </div>
                <div style="display:flex;gap:.4rem">@if ($l->is_urgent)<span class="badge urgent">Prioritas</span>@endif<span class="badge {{ $l->status }}">{{ $l->statusLabel() }}</span></div>
            </header>
            <p class="body">{{ \Illuminate\Support\Str::limit($l->body, 220) }}</p>
        </a>
    @empty
        <div class="card empty"><div class="e">📭</div>Tidak ada surat di kategori ini.</div>
    @endforelse
</div>
{{ $letters->links('pagination.feelora') }}
@endsection
