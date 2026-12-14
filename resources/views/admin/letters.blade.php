@extends('layouts.app')
@section('title', 'Pemantauan Surat')
@section('heading')Pemantauan <em class="grad">surat</em>@endsection
@section('sub', 'Hanya untuk pemantauan layanan. Identitas pengirim sengaja disembunyikan.')

@section('content')
<nav class="tabs">
    <a href="{{ route('admin.letters') }}" class="{{ ! $status ? 'on' : '' }}">Semua</a>
    <a href="?status=pending" class="{{ $status === 'pending' ? 'on' : '' }}">Pending</a>
    <a href="?status=dijawab" class="{{ $status === 'dijawab' ? 'on' : '' }}">Dijawab</a>
</nav>
<div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Judul</th><th>Masuk</th><th>Status</th><th>Dijawab oleh</th></tr></thead>
        <tbody>
        @forelse ($letters as $l)
            <tr>
                <td>#{{ $l->code }}</td>
                <td>{{ \Illuminate\Support\Str::limit($l->subject, 60) }} @if ($l->is_urgent)<span class="badge urgent">Prioritas</span>@endif</td>
                <td class="muted">{{ $l->created_at->translatedFormat('d M Y H:i') }}</td>
                <td><span class="badge {{ $l->status }}">{{ $l->statusLabel() }}</span></td>
                <td class="muted">{{ $l->answeredBy?->name ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Belum ada surat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $letters->links('pagination.feelora') }}
@endsection
