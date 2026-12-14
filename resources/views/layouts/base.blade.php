<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Feelora') · Ruang aman bercerita mahasiswa</title>
    <meta name="description" content="Feelora — teman AI, konselor sebaya, dan kotak surat curhat anonim untuk mahasiswa.">
    <meta name="theme-color" content="#F7FBFF">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%2391BDE0'/%3E%3Cellipse cx='11.2' cy='13' rx='1.7' ry='2' fill='%231f3547'/%3E%3Cellipse cx='20.8' cy='13' rx='1.7' ry='2' fill='%231f3547'/%3E%3Cpath d='M9.8 19.2c1.7 3.6 10.7 3.6 12.4 0' stroke='%231f3547' stroke-width='2.2' stroke-linecap='round' fill='none'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Caveat:wght@500&family=Figtree:wght@400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,500..700;1,9..144,500..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>try{document.documentElement.dataset.theme=localStorage.getItem('fl-theme-v2')||'light'}catch(e){}</script>
    <link rel="stylesheet" href="{{ asset('css/feelora.css') }}?v={{ @filemtime(public_path('css/feelora.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/feelora-pages.css') }}?v={{ @filemtime(public_path('css/feelora-pages.css')) }}">
</head>
<body>
<div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
<div class="grain" aria-hidden="true"></div>

@yield('body')

@if (session('toast'))
<script>window.__toasts = [@json(session('toast'))];</script>
@endif
<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
