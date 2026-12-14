@extends('layouts.app')
@section('title', 'Profil Konselor')
@section('heading')Profil <em class="grad">konselor</em>@endsection
@section('sub', 'Ini yang dilihat mahasiswa di halaman Profil Konselor.')

@section('content')
<form method="POST" action="{{ route('counselor.profile.update') }}" class="card" style="max-width:700px">
    @csrf @method('PATCH')
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.4rem">
        <span class="avatar" style="--c: {{ $user->accent }};margin:0">{{ $user->initials() }}</span>
        <div>
            <b style="font-size:1.2rem">{{ $user->displayName() }}</b>
            <div class="muted" style="font-size:.85rem">{{ $user->email }}</div>
            @if ($user->is_verified)<span class="k-verified" style="margin-top:.3rem"><x-icon name="shield" /> Terverifikasi</span>@else<span class="hint">Belum diverifikasi admin</span>@endif
        </div>
    </div>
    <div class="row">
        <div class="field"><label for="degree">Gelar</label><input id="degree" name="degree" value="{{ old('degree', $user->degree) }}" maxlength="40" placeholder="mis. M.Psi, S.Psi, M.Pd">@error('degree')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="education">Pendidikan terakhir</label><input id="education" name="education" value="{{ old('education', $user->education) }}" maxlength="160" placeholder="mis. S2 Psikologi — Nama Universitas">@error('education')<span class="err">{{ $message }}</span>@enderror</div>
    </div>
    <div class="field"><label for="specialty">Spesialisasi (pisahkan dengan koma)</label><input id="specialty" name="specialty" value="{{ old('specialty', $user->specialty) }}" maxlength="120" placeholder="mis. Akademik, Manajemen Stres, Motivasi">@error('specialty')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="certifications">Sertifikasi (satu per baris)</label><textarea id="certifications" name="certifications" maxlength="1000" style="min-height:90px">{{ old('certifications', $user->certifications) }}</textarea>@error('certifications')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="bio">Bio singkat</label><textarea id="bio" name="bio" maxlength="600" style="min-height:110px">{{ old('bio', $user->bio) }}</textarea>@error('bio')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="row">
        <div class="field"><label for="accent">Warna avatar</label><input id="accent" type="color" name="accent" value="{{ old('accent', $user->accent) }}" style="height:48px;padding:.3rem"></div>
        <div class="field"><label>Ketersediaan</label><label class="check" style="padding:.8rem 0"><input type="checkbox" name="is_available" value="1" {{ $user->is_available ? 'checked' : '' }}> Menerima obrolan baru</label></div>
    </div>
    <p class="hint" style="margin-bottom:1rem">Isi gelar dan pendidikan sesuai data yang sebenarnya. Lencana “Terverifikasi” diberikan admin.</p>
    <button class="btn btn-primary">Simpan profil</button>
</form>
@endsection