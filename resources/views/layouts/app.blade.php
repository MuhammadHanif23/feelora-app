@extends('layouts.base')

@php
    $u = auth()->user();
    $nav = [];
    $badgeReplies = 0; $badgePending = 0; $badgeChats = 0;

    if ($u->isStudent()) {
        $badgeReplies = \App\Models\Letter::where('user_id', $u->id)->where('status', 'dijawab')->whereNull('read_by_user_at')->count();
        $nav = [
            ['Beranda', 'student.home', 'home', null],
            ['Teman AI', 'student.bot', 'bot', null],
            ['Konselor', 'student.counselors', 'users', null],
            ['Kotak Surat', 'student.letter.create', 'mail', null],
            ['Kuesioner', 'quiz', 'sparkle', null],
            ['Riwayat Akun', 'student.history', 'clock', $badgeReplies ?: null],
        ];
    } elseif ($u->isCounselor()) {
        $badgePending = \App\Models\Letter::where('status', 'pending')->count();
        $nav = [
            ['Ringkasan', 'counselor.dashboard', 'home', null],
            ['Surat Masuk', 'counselor.letters', 'inbox', $badgePending ?: null],
            ['Obrolan', 'counselor.chats', 'users', null],
            ['Profil Konselor', 'counselor.profile', 'heart', null],
        ];
    } else {
        $nav = [
            ['Ringkasan', 'admin.dashboard', 'chart', null],
            ['Pengguna', 'admin.users', 'users', null],
            ['Kotak Surat', 'admin.letters', 'mail', null],
            ['Ruang Konselor', 'counselor.dashboard', 'heart', null],
        ];
    }
    $roleLabel = ['mahasiswa' => 'Mahasiswa', 'konselor' => 'Konselor', 'admin' => 'Admin'][$u->role] ?? $u->role;
@endphp

@section('body')
<div class="shell">
    <aside class="side" id="side">
        <div style="display:flex;align-items:center;justify-content:space-between">
            @include('partials.logo')
            @include('partials.theme-toggle')
        </div>

        <nav class="side-nav" aria-label="Dashboard">
            <span class="side-label">{{ $roleLabel }}</span>
            @foreach ($nav as [$label, $route, $icon, $count])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($route) || request()->routeIs($route.'.*') ? 'active' : '' }}">
                    <x-icon :name="$icon" /> {{ $label }}
                    @if ($count)<span class="count">{{ $count }}</span>@endif
                </a>
            @endforeach
            <span class="side-label">Akun</span>
            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><x-icon name="user" /> Akun saya</a>
            <a href="{{ route('home') }}"><x-icon name="sparkle" /> Halaman depan</a>
        </nav>

        <div class="side-foot">
            <div class="me">
                <span class="avatar sm" style="--c: {{ $u->accent }}">{{ $u->initials() }}</span>
                <div><b>{{ \Illuminate\Support\Str::limit($u->name, 20) }}</b><small>{{ $roleLabel }}</small></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-sm btn-block"><x-icon name="logout" /> Keluar</button>
            </form>
        </div>
    </aside>
    <div class="scrim"></div>

    <main class="main">
        @hasSection('bare')
            @yield('content')
        @else
            <div class="topbar">
                <div style="display:flex;gap:1rem;align-items:center">
                    <button type="button" class="icon-btn menu-btn" data-side-toggle aria-label="Menu"><x-icon name="menu" /></button>
                    <div>
                        <h1>@yield('heading')</h1>
                        <p>@yield('sub')</p>
                    </div>
                </div>
                <div class="nav-cta">@yield('actions')</div>
            </div>
            @yield('content')
        @endif
    </main>
</div>
@endsection
