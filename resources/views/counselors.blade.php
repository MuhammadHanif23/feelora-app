@extends('layouts.site')
@section('title', 'Profil Konselor')

@section('content')
<section class="page-head">
    <div class="container">
        <span class="eyebrow reveal">Tim Konselor</span>
        <h1 class="reveal" style="--d:.06s">Kenali <em class="grad">Konselor Kami</em></h1>
        <p class="reveal" style="--d:.12s">Lihat profil, spesialisasi, dan rekam jejak konselor sebelum memutuskan untuk bercerita.</p>
    </div>
</section>

<section class="section" style="padding-top:1.5rem">
    <div class="container">
        @if ($counselors->isEmpty())
            <div class="card empty"><div class="e">🌱</div>Konselor akan segera hadir.</div>
        @else
            {{-- ===== LEADERBOARD ===== --}}
            <div class="lb reveal">
                <h2><span class="lb-ico">🏅</span> Leaderboard Konselor Terbaik</h2>
                <p>Dihitung dengan formula: <code>(Jumlah Kasus × Bobot) + (Rata-rata Rating × 10)</code></p>
                <div class="lb-list">
                    @foreach ($counselors as $c)
                        <button type="button" class="lb-item" data-open="m-{{ $c->id }}">
                            <span class="lb-pos {{ $loop->iteration <= 3 ? 'p'.$loop->iteration : 'pn' }}">{{ $loop->iteration }}</span>
                            <span class="avatar sm" style="--c: {{ $c->accent }}">{{ $c->initials() }}</span>
                            <span class="lb-info">
                                <b>{{ $c->displayName() }}</b>
                                <small>{{ implode(' · ', array_slice($c->specialtyTags(), 0, 2)) ?: 'Konselor' }}</small>
                                <span class="lb-stars">
                                    @for ($i = 1; $i <= 5; $i++)<i class="{{ $i <= round($c->stat_rating) ? 'on' : '' }}">★</i>@endfor
                                    <em>{{ $c->stat_reviews ? number_format($c->stat_rating, 2, ',', '.') : 'Belum ada ulasan' }}</em>
                                </span>
                            </span>
                            <span class="lb-score"><strong>{{ number_format($c->stat_score, 2, ',', '.') }}</strong><small>{{ $c->stat_cases }} kasus</small></span>
                        </button>
                    @endforeach
                </div>
                <p class="lb-note">Kasus = surat yang dijawab + obrolan yang dibalas. Bobot 1,0 bila rating ≥ 4; 0,8 bila rating ≥ 3 atau belum ada ulasan; 0,5 bila di bawahnya.</p>
            </div>

            {{-- ===== FILTER ===== --}}
            <div class="filter-bar reveal">
                <button type="button" class="filter-chip active" data-filter="">Semua</button>
                @foreach ($tags as $t)
                    <button type="button" class="filter-chip" data-filter="{{ mb_strtolower($t) }}">{{ $t }}</button>
                @endforeach
            </div>

            {{-- ===== KARTU PROFIL ===== --}}
            <div class="kgrid" id="kGrid">
                @foreach ($counselors as $c)
                    @include('partials.counselor-card', ['c' => $c, 'delay' => ($loop->index % 3) * .06, 'full' => true])
                @endforeach
            </div>

            <p class="center" style="margin-top:2.5rem"><a class="btn btn-primary" href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.counselors') : route('register') }}">Mulai ngobrol dengan konselor <x-icon name="arrow" /></a></p>

            {{-- ===== TEMPLATE MODAL PROFIL LENGKAP ===== --}}
            @foreach ($counselors as $c)
                @php $maxDist = max(1, max($c->stat_dist)); @endphp
                <template id="m-{{ $c->id }}">
                    <div class="m-head">
                        <div class="avatar" style="--c: {{ $c->accent }};margin:0">{{ $c->initials() }}</div>
                        <div>
                            <h3>{{ $c->displayName() }}</h3>
                            @if ($c->education)<div class="k-edu">{{ $c->education }}</div>@endif
                            @if ($c->is_verified)<span class="k-verified"><x-icon name="shield" /> Terverifikasi</span>@endif
                        </div>
                    </div>
                    <div class="m-stats">
                        <div><strong>{{ $c->stat_cases }}</strong><small>Total kasus</small></div>
                        <div><strong><span class="star-i">★</span> {{ $c->stat_reviews ? number_format($c->stat_rating, 2, ',', '.') : '—' }}</strong><small>Rating rata-rata</small></div>
                        <div><strong>{{ number_format($c->stat_score, 1, ',', '.') }}</strong><small>Skor · peringkat #{{ $c->stat_rank }}</small></div>
                    </div>
                    <h4>Tentang</h4>
                    <p class="muted">{{ $c->bio ?: 'Siap mendengarkan ceritamu dengan hangat dan tanpa menghakimi.' }}</p>
                    <h4>Spesialisasi</h4>
                    <div class="k-tags">@foreach ($c->specialtyTags() as $t)<span class="k-tag">{{ $t }}</span>@endforeach</div>
                    @if ($c->certificationList())
                        <h4>Sertifikasi</h4>
                        <ul class="cert">@foreach ($c->certificationList() as $cert)<li>{{ $cert }}</li>@endforeach</ul>
                    @endif
                    <h4>Distribusi rating ({{ $c->stat_reviews }} ulasan)</h4>
                    <div class="dist">
                        @foreach ($c->stat_dist as $star => $n)
                            <div class="dist-row"><span>{{ $star }} ★</span><div class="dist-bg"><i style="width: {{ $n / $maxDist * 100 }}%"></i></div><span>{{ $n }}</span></div>
                        @endforeach
                    </div>
                    <div class="m-actions">
                        <a class="btn btn-primary" href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.counselors') : route('register') }}">Pilih Konselor</a>
                        <button type="button" class="btn btn-ghost" data-close>Tutup</button>
                    </div>
                </template>
            @endforeach
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/konselor.js') }}?v={{ @filemtime(public_path('js/konselor.js')) }}"></script>
@endpush