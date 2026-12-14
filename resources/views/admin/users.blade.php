@extends('layouts.app')
@section('title', 'Pengguna')
@section('heading')Kelola <em class="grad">pengguna</em>@endsection
@section('sub', 'Ubah peran, nonaktifkan, atau tambahkan konselor dan admin.')

@section('content')
<form class="filters" method="GET">
    <input class="input" name="q" value="{{ $q }}" placeholder="Cari nama, email, atau NIM…">
    <select class="mini" name="role" onchange="this.form.submit()">
        <option value="">Semua peran</option>
        @foreach (['mahasiswa', 'konselor', 'admin'] as $r)<option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>@endforeach
    </select>
    <button class="btn btn-ghost btn-sm">Cari</button>
</form>

<div class="table-wrap">
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td><b>{{ $u->displayName() }}</b>@if ($u->role === 'konselor' && $u->is_verified) <span class="k-verified"><x-icon name="shield" /> Terverifikasi</span>@endif @if ($u->nim)<div class="faint" style="font-size:.75rem">{{ $u->nim }}{{ $u->prodi ? ' · '.$u->prodi : '' }}</div>@endif</td>
                <td class="muted">{{ $u->email }}</td>
                <td>
                    @if ($u->id === auth()->id()) <span class="tag">{{ $u->role }} (kamu)</span>
                    @else
                        <form method="POST" action="{{ route('admin.users.update', $u) }}">@csrf @method('PATCH')
                            <select class="mini" name="role" onchange="this.form.submit()">
                                @foreach (['mahasiswa', 'konselor', 'admin'] as $r)<option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>@endforeach
                            </select>
                        </form>
                    @endif
                </td>
                    @if ($u->role === 'konselor')
                        <form method="POST" action="{{ route('admin.users.update', $u) }}" style="display:inline">@csrf @method('PATCH')
                            <input type="hidden" name="is_verified" value="{{ $u->is_verified ? 0 : 1 }}">
                            <button class="btn btn-ghost btn-sm">{{ $u->is_verified ? 'Cabut verifikasi' : 'Verifikasi' }}</button>
                        </form>
                    @endif
                <td><span class="status-dot {{ $u->is_active ? 'ok' : 'bad' }}"></span>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td style="text-align:right;white-space:nowrap">
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.update', $u) }}" style="display:inline">@csrf @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $u->is_active ? 0 : 1 }}">
                            <button class="btn btn-ghost btn-sm">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline" onsubmit="return confirm('Hapus akun {{ e($u->name) }} beserta datanya?')">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links('pagination.feelora') }}

<div class="section-title"><h2>Tambah akun</h2></div>
<form method="POST" action="{{ route('admin.users.store') }}" class="card" style="max-width:760px">
    @csrf
    <div class="row">
        <div class="field"><label>Nama</label><input name="name" value="{{ old('name') }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
    </div>
    <div class="row">
        <div class="field"><label>Peran</label><select name="role"><option value="konselor">Konselor</option><option value="admin">Admin</option><option value="mahasiswa">Mahasiswa</option></select></div>
        <div class="field"><label>Kata sandi sementara</label><input type="password" name="password" required minlength="8">@error('password')<span class="err">{{ $message }}</span>@enderror</div>
    </div>
            <div class="row">
        <div class="field"><label>Gelar (konselor)</label><input name="degree" value="{{ old('degree') }}" placeholder="mis. M.Psi"></div>
        <div class="field"><label>Pendidikan terakhir (konselor)</label><input name="education" value="{{ old('education') }}" placeholder="mis. S2 Psikologi — Nama Universitas"></div>
    </div>
    <div class="field"><label>Spesialisasi konselor (pisahkan dengan koma)</label><input name="specialty" value="{{ old('specialty') }}" placeholder="mis. Akademik, Manajemen Stres"></div>
    <button class="btn btn-primary"><x-icon name="plus" /> Buat akun</button>
</form>
@endsection
