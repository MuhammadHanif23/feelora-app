@extends('layouts.app')
@section('title', 'Ruang Konselor')
@section('heading')Ruang <em class="grad">Konselor</em>@endsection
@section('sub', 'Halo '.auth()->user()->name.'. Ini yang menunggu kehadiranmu hari ini.')

@section('content')
<div class="grid-4">
    <a href="{{ route('counselor.letters', ['status' => 'pending']) }}" class="card kpi hover"><div class="ic"><x-icon name="inbox" /></div><b>{{ $pendingCount }}</b><span>Surat Pending</span></a>
    <a href="{{ route('counselor.letters', ['status' => 'pending']) }}" class="card kpi hover"><div class="ic" style="color:var(--red);background:rgba(251,113,133,.18)"><x-icon name="alert" /></div><b>{{ $urgentCount }}</b><span>Surat prioritas (kata berisiko)</span></a>
    <a href="{{ route('counselor.chats') }}" class="card kpi hover"><div class="ic"><x-icon name="users" /></div><b>{{ $unreadChats }}</b><span>Pesan belum dibaca</span></a>
    <div class="card kpi"><div class="ic"><x-icon name="check" /></div><b>{{ $answeredByMe }}</b><span>Surat yang kamu jawab</span></div>
</div>

<div class="grid-2" style="margin-top:1.4rem;align-items:start">
    <section>
        <div class="section-title" style="margin-top:0"><h2>Surat menunggu</h2><a class="muted" style="font-size:.85rem" href="{{ route('counselor.letters') }}">Lihat semua →</a></div>
        <div class="stack">
            @forelse ($pendingLetters as $l)
                <a href="{{ route('counselor.letters.show', $l) }}" class="card hist-item hover">
                    <div class="grow"><div class="t">{{ $l->subject }}</div><small>#{{ $l->code }} · {{ $l->created_at->diffForHumans() }}</small></div>
                    @if ($l->is_urgent)<span class="badge urgent">Prioritas</span>@endif
                    <span class="badge pending">Pending</span>
                </a>
            @empty
                <div class="card empty"><div class="e">🎉</div>Semua surat sudah dijawab. Terima kasih!</div>
            @endforelse
        </div>
    </section>
    <section>
        <div class="section-title" style="margin-top:0"><h2>Obrolan terbaru</h2><a class="muted" style="font-size:.85rem" href="{{ route('counselor.chats') }}">Buka inbox →</a></div>
        <div class="stack">
            @forelse ($chats as $c)
                @php $n = $c->unreadForCounselor(); @endphp
                <a href="{{ route('counselor.chats', ['c' => $c->id]) }}" class="card hist-item hover">
                    <span class="avatar sm">🕊</span>
                    <div class="grow"><div class="t">{{ $c->counselor_label ?: $c->studentDisplayName() }}</div><small>{{ optional($c->last_message_at ?? $c->created_at)->diffForHumans() }}</small></div>
                    @if ($n)<span class="unread">{{ $n }}</span>@endif
                </a>
            @empty
                <div class="card empty"><div class="e">🕊️</div>Belum ada mahasiswa yang memilihmu.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
