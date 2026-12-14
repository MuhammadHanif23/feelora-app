@extends('layouts.app')
@section('title', 'Admin')
@section('heading')Panel <em class="grad">Admin</em>@endsection
@section('sub', 'Gambaran seluruh aktivitas Feelora. Identitas pengirim surat tidak ditampilkan.')

@section('content')
@php $max = max(1, $series->max(fn ($s) => max($s['letters'], $s['messages']))); @endphp
<div class="grid-4">
    <div class="card kpi"><div class="ic"><x-icon name="user" /></div><b>{{ $users['mahasiswa'] }}</b><span>Mahasiswa</span></div>
    <div class="card kpi"><div class="ic"><x-icon name="heart" /></div><b>{{ $users['konselor'] }}</b><span>Konselor sebaya</span></div>
    <div class="card kpi"><div class="ic"><x-icon name="mail" /></div><b>{{ $letters['total'] }}</b><span>Total surat · {{ $letters['pending'] }} pending · {{ $letters['answered'] }} dijawab</span></div>
    <div class="card kpi"><div class="ic" style="color:var(--red);background:rgba(251,113,133,.18)"><x-icon name="alert" /></div><b>{{ $letters['urgent'] }}</b><span>Surat prioritas belum dijawab</span></div>
</div>

<div class="grid-2" style="margin-top:1.2rem;align-items:start">
    <section class="card">
        <h2 style="font-family:var(--font-b);font-weight:800;font-size:1.1rem;margin-bottom:.4rem">Aktivitas 7 hari</h2>
        <div class="legend"><span><i style="background:var(--accent)"></i>Pesan</span><span><i style="background:var(--mint)"></i>Surat</span></div>
        <div class="bars">
            @foreach ($series as $s)
                <div class="g"><div class="pair">
                    <div class="b" style="height: {{ max(2, $s['messages'] / $max * 100) }}%" title="{{ $s['messages'] }} pesan"></div>
                    <div class="b l" style="height: {{ max(2, $s['letters'] / $max * 100) }}%" title="{{ $s['letters'] }} surat"></div>
                </div><small>{{ $s['label'] }}</small></div>
            @endforeach
        </div>
    </section>
    <section class="stack">
        <div class="card">
            <h3 style="font-family:var(--font-b);font-weight:800;margin-bottom:.6rem">Obrolan</h3>
            <p class="muted" style="font-size:.92rem">🤖 {{ $chats['bot'] }} obrolan Teman AI · 🫶 {{ $chats['konselor'] }} obrolan konselor · {{ $chats['messages'] }} pesan total</p>
        </div>
    </section>
</div>
@endsection
