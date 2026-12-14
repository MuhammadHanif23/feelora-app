@extends('layouts.auth')
@section('title', 'Lupa sandi')

@section('content')
<h1>Lupa <em class="grad">sandi?</em></h1>
<p class="sub">Masukkan emailmu, kami kirim tautan untuk membuat sandi baru.</p>
@if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<span class="err">{{ $message }}</span>@enderror
    </div>
    <button class="btn btn-primary btn-block">Kirim tautan reset</button>
</form>
<p class="auth-foot"><a href="{{ route('login') }}">← Kembali masuk</a></p>
@endsection
