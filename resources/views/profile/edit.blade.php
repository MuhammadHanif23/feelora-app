@extends('layouts.app')
@section('title', 'Akun saya')
@section('heading')Akun <em class="grad">saya</em>@endsection
@section('sub', 'Kelola data diri dan kata sandimu.')

@section('content')
<div class="grid-2" style="align-items:start">
    <div class="stack">
        <form method="POST" action="{{ route('profile.update') }}" class="card">
            @csrf @method('PATCH')
            <h3 style="font-family:var(--font-b);font-weight:800;margin-bottom:1rem">Data diri</h3>
            @if (session('status') === 'profile-updated')<div class="alert ok">Tersimpan.</div>@endif
            <div class="field"><label>Nama</label><input name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</div>
            <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
            @if ($user->isStudent())
                <div class="row">
                    <div class="field"><label>NIM</label><input name="nim" value="{{ old('nim', $user->nim) }}"></div>
                    <div class="field"><label>Prodi</label><input name="prodi" value="{{ old('prodi', $user->prodi) }}"></div>
                </div>
            @endif
            <button class="btn btn-primary">Simpan</button>
        </form>

        <form method="POST" action="{{ route('password.update') }}" class="card">
            @csrf @method('PUT')
            <h3 style="font-family:var(--font-b);font-weight:800;margin-bottom:1rem">Ganti kata sandi</h3>
            @if (session('status') === 'password-updated')<div class="alert ok">Sandi diperbarui.</div>@endif
            <div class="field"><label>Sandi saat ini</label><input type="password" name="current_password" autocomplete="current-password">@error('current_password', 'updatePassword')<span class="err">{{ $message }}</span>@enderror</div>
            <div class="field"><label>Sandi baru</label><input type="password" name="password" autocomplete="new-password">@error('password', 'updatePassword')<span class="err">{{ $message }}</span>@enderror</div>
            <div class="field"><label>Ulangi sandi baru</label><input type="password" name="password_confirmation" autocomplete="new-password"></div>
            <button class="btn btn-primary">Perbarui sandi</button>
        </form>
    </div>

    <form method="POST" action="{{ route('profile.destroy') }}" class="card" onsubmit="return confirm('Hapus akunmu secara permanen? Semua obrolan & surat ikut terhapus.')">
        @csrf @method('DELETE')
        <h3 style="font-family:var(--font-b);font-weight:800;margin-bottom:.6rem;color:var(--red)">Hapus akun</h3>
        <p class="muted" style="font-size:.9rem;margin-bottom:1rem">Seluruh data — obrolan, surat, dan catatan mood — akan terhapus permanen dan tidak bisa dikembalikan.</p>
        <div class="field"><label>Konfirmasi dengan sandimu</label><input type="password" name="password" required>@error('password', 'userDeletion')<span class="err">{{ $message }}</span>@enderror</div>
        <button class="btn btn-danger">Hapus akun saya</button>
    </form>
</div>
@endsection
