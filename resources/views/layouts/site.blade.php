@extends('layouts.base')

@php
    $home = route('home');
    // [label, href, id bagian (untuk penanda aktif), apakah tombol Beranda]
    $links = [
        ['Beranda', $home, 'top', true],
        ['Tentang', $home.'#tentang', 'tentang', false],
        ['Konselor', $home.'#konselor', 'konselor', false],
        ['Layanan', $home.'#ruang', 'ruang', false],
        ['Kotak Surat', $home.'#surat', 'surat', false],
        ['Statistik', $home.'#statistik', 'statistik', false],
        ['FAQ', $home.'#faq', 'faq', false],
    ];

    // Kolom footer: judul => [[label, tautan, ikon], ...]
    $footer = [
        'Platform' => [
            ['Profil Konselor', route('counselors.public'), 'users'],
            ['Kuesioner Kesehatan Mental', route('quiz'), 'sparkle'],
            ...(auth()->check()
                ? [['Dashboard Saya', route('dashboard'), 'home']]
                : [['Login', route('login'), 'logout'], ['Daftar', route('register'), 'plus']]),
        ],
        'Mahasiswa' => [
            ['Teman AI', route('student.bot'), 'bot'],
            ['Konsultasi Konselor', route('student.counselors'), 'users'],
            ['Kotak Surat Curhat', route('student.letter.create'), 'mail'],
            ['Riwayat Akun', route('student.history'), 'clock'],
        ],
        'Konselor' => [
            ['Dashboard', route('counselor.dashboard'), 'home'],
            ['Surat Masuk', route('counselor.letters'), 'inbox'],
            ['Obrolan', route('counselor.chats'), 'users'],
            ['Profil Konselor', route('counselor.profile'), 'heart'],
        ],
        'Admin' => [
            ['Dashboard', route('admin.dashboard'), 'chart'],
            ['Kelola Pengguna', route('admin.users'), 'users'],
            ['Pemantauan Surat', route('admin.letters'), 'mail'],
        ],
    ];
@endphp

@section('body')
<header class="nav">
    <div class="container">
        <div class="nav-in">
            @include('partials.logo')
            <nav class="nav-links" aria-label="Utama">
                @foreach ($links as [$label, $href, $spy, $isHome])
                    <a href="{{ $href }}" data-spy="{{ $spy }}" @if ($isHome) data-home @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="nav-cta">
                @include('partials.theme-toggle')
                <div class="nav-btns">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Buka dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Gratis</a>
                    @endauth
                </div>
                <button type="button" class="icon-btn only-mobile" data-nav-toggle aria-label="Menu"><x-icon name="menu" /></button>
            </div>
        </div>
        <div class="nav-drawer">
            @foreach ($links as [$label, $href, $spy, $isHome])
                <a href="{{ $href }}" @if ($isHome) data-home @endif>{{ $label }}</a>
            @endforeach
            <a href="{{ route('quiz') }}">Kuesioner</a>
            <div class="drawer-btns">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</header>

<main>@yield('content')</main>

<footer class="footer">
    <div class="container">
        <div class="f-grid">
            <div class="f-brand">
                @include('partials.logo')
                <p>Platform konseling untuk mahasiswa. Aman, anonim, dan terpercaya.</p>
                <small>Versi 1.0</small>
            </div>

            @foreach ($footer as $title => $items)
                <nav class="f-col" aria-label="{{ $title }}">
                    <h4>{{ $title }}</h4>
                    @foreach ($items as [$flabel, $fhref, $ficon])
                        <a href="{{ $fhref }}"><x-icon :name="$ficon" /> {{ $flabel }}</a>
                    @endforeach
                </nav>
            @endforeach
        </div>

        <div class="f-bottom">
            <span>© {{ date('Y') }} Feelora · Semua hak dilindungi</span>
            <span>Dibuat dengan <b class="f-heart">♥</b> untuk mahasiswa diIndonesia</span>
        </div>
    </div>
</footer>
@endsection