@extends('layouts.site')
@section('title', 'Kuesioner Kesehatan Mental')

@php
    $counselUrl = auth()->check() && auth()->user()->isStudent() ? route('student.counselors') : route('register');
@endphp

@section('content')
<section class="q-hero">
    <div class="container center">
        <span class="eyebrow reveal">Cek kondisi mental</span>
        <h1 class="reveal" style="--d:.06s">Kuesioner <em class="grad">Kesehatan Mental</em></h1>
        <p class="reveal" style="--d:.12s">Refleksikan kondisimu lewat 30 pertanyaan singkat. Gratis, anonim, dan hanya butuh sekitar 10 menit.</p>
    </div>
</section>

<section class="q-wrap">
    <div class="container" id="quiz">
        <div class="q-progress">
            <div class="q-meta">
                <span class="q-sec">
                    <span class="logo-mark q-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none">
                            <ellipse class="eye" cx="11.2" cy="13" rx="1.7" ry="2" fill="#1f3547"/>
                            <ellipse class="eye" cx="20.8" cy="13" rx="1.7" ry="2" fill="#1f3547"/>
                            <path d="M9.8 19.2c1.7 3.6 10.7 3.6 12.4 0" stroke="#1f3547" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span id="qSec">Suasana Hati</span>
                </span>
                <span id="qCount">0 / 30</span>
            </div>
            <div class="q-track"><i id="qBarFill"></i><span id="qTicks"></span></div>
        </div>

        <div id="qForm"></div>

        <div class="q-nav" id="qNav">
            <button type="button" class="btn btn-ghost" id="qPrev">← Kembali</button>
            <button type="button" class="btn btn-primary" id="qNext">Lanjut →</button>
        </div>

        <div id="qResult" hidden>
            <div class="card q-result">
                <div class="q-emoji" id="rEmoji"></div>
                <div class="q-score" id="rScore">—</div>
                <div class="q-label" id="rLabel"></div>
                <div class="q-meter"><i id="rBar"></i></div>
                <p class="q-desc" id="rDesc"></p>
                <div class="q-cats" id="rCats"></div>
                <div id="rCritical"></div>
            </div>
            <div class="q-actions">
                <a class="btn btn-primary btn-block" href="{{ $counselUrl }}">💬 Konsultasi dengan Konselor</a>
                <button type="button" class="btn btn-ghost btn-block" id="qRetry">↻ Isi Ulang Kuesioner</button>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/kuesioner.js') }}?v={{ @filemtime(public_path('js/kuesioner.js')) }}"></script>
@endpush