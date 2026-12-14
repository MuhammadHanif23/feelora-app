@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<h1>Selamat datang <em class="grad">kembali</em></h1>
<p class="sub">Masuk untuk lanjut bercerita, membaca balasan, atau mengelola layananmu.</p>

@if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="kamu@kampus.ac.id">
        @error('email')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        @error('password')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.3rem">
        <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
        <a href="{{ route('password.request') }}" class="muted" style="font-size:.85rem">Lupa sandi?</a>
    </div>
    <button class="btn btn-primary btn-block">Masuk <x-icon name="arrow" /></button>
</form>

<p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai mahasiswa</a></p>

@if (app()->environment('local'))
<div class="demo-box">
    <b>Akun demo (hanya muncul di lokal)</b>
    <button type="button" data-fill="mahasiswa@feelora.test|password">🎓 Mahasiswa — mahasiswa@feelora.test</button>
    <button type="button" data-fill="konselor@feelora.test|password">🫶 Konselor — konselor@feelora.test</button>
    <button type="button" data-fill="admin@feelora.test|password">🛡️ Admin — admin@feelora.test</button>
</div>
@endif
@endsection
