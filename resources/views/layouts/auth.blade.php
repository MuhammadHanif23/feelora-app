@extends('layouts.base')

@section('body')
<div class="auth">
    <aside class="auth-art" aria-hidden="true">
        <div class="orb"></div>
        <blockquote>“Tidak apa-apa untuk tidak baik-baik saja. Yang penting, kamu tidak sendirian.”</blockquote>
    </aside>
    <section class="auth-form">
        <div class="auth-card">
            <div style="display:flex;justify-content:space-between;align-items:center">
                @include('partials.logo')
                @include('partials.theme-toggle')
            </div>
            @yield('content')
        </div>
    </section>
</div>
@endsection
