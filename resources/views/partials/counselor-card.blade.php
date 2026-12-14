{{-- Kartu profil konselor. $c harus berasal dari CounselorStats (punya atribut stat_*). $full=true menampilkan tombol aksi. --}}
@php $full = $full ?? false; $rank = $c->stat_rank ?? null; @endphp
<article class="card kcard hover reveal" id="k-{{ $c->id }}" data-tags="{{ mb_strtolower(implode('|', $c->specialtyTags())) }}" style="--d: {{ $delay ?? 0 }}s">
    <div class="k-top">
        <div class="avatar k-av" style="--c: {{ $c->accent }}">{{ $c->initials() }}<span class="dot {{ $c->is_available ? '' : 'off' }}"></span></div>
        <div class="k-id">
            <h3>{{ $c->displayName() }}</h3>
            @if ($c->education)<div class="k-edu">{{ $c->education }}</div>@endif
            @if ($c->is_verified)<span class="k-verified"><x-icon name="shield" /> Terverifikasi</span>@endif
        </div>
        @if ($rank)<span class="k-rank {{ $rank <= 3 ? 'r'.$rank : '' }}">#{{ $rank }}</span>@endif
    </div>
    <p class="k-bio">{{ \Illuminate\Support\Str::limit($c->bio ?: 'Siap mendengarkan ceritamu dengan hangat dan tanpa menghakimi.', $full ? 220 : 110) }}</p>
    <div class="k-tags">@foreach ($c->specialtyTags() as $t)<span class="k-tag">{{ $t }}</span>@endforeach</div>
    <div class="k-stats">
        <div><strong>{{ $c->stat_cases }}</strong><small>Kasus</small></div>
        <div><strong><span class="star-i">★</span> {{ $c->stat_reviews ? number_format($c->stat_rating, 2, ',', '.') : '—' }}</strong><small>Rating</small></div>
        <div><strong>{{ number_format($c->stat_score, 1, ',', '.') }}</strong><small>Skor</small></div>
    </div>
    @if ($full)
        <div class="k-actions">
            <a class="btn btn-primary btn-sm" href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.counselors') : route('register') }}">Pilih Konselor</a>
            <button type="button" class="btn btn-ghost btn-sm" data-open="m-{{ $c->id }}">Profil Lengkap</button>
        </div>
    @else
        <a class="k-more" href="{{ route('counselors.public') }}#k-{{ $c->id }}">Profil lengkap <x-icon name="arrow" /></a>
    @endif
</article>