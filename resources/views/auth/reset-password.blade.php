@extends('layouts.auth')
@section('title', 'Reset sandi')

@section('content')
<h1>Sandi <em class="grad">baru</em></h1>
<p class="sub">Pilih sandi baru yang mudah kamu ingat.</p>
<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password">Sandi baru</label><input id="password" type="password" name="password" required autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password_confirmation">Ulangi sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required></div>
    <button class="btn btn-primary btn-block">Simpan sandi</button>
</form>
@endsection
