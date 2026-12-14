@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
<h1>Mulai <em class="grad">bercerita</em></h1>
<p class="sub">Akun mahasiswa gratis. Suratmu tetap anonim bagi konselor.</p>

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="field">
        <label for="name">Nama (boleh nama panggilan)</label>
        <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="row">
        <div class="field"><label for="nim">NIM (opsional)</label><input id="nim" name="nim" value="{{ old('nim') }}">@error('nim')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="prodi">Prodi (opsional)</label><input id="prodi" name="prodi" value="{{ old('prodi') }}">@error('prodi')<span class="err">{{ $message }}</span>@enderror</div>
    </div>
    <div class="row">
        <div class="field"><label for="password">Kata sandi</label><input id="password" type="password" name="password" required autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">Ulangi sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    </div>
    <button class="btn btn-primary btn-block">Buat akun <x-icon name="arrow" /></button>
</form>
<p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
