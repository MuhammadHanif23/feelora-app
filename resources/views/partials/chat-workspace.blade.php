{{--
  Ruang obrolan bersama: dipakai oleh Teman AI ($mode=bot), Konselor sisi mahasiswa ($mode=konselor),
  dan Inbox konselor ($mode=counselor).
--}}
@php
    $isBot = $mode === 'bot';
    $isCounselorSide = $mode === 'counselor';
    $own = $isCounselorSide ? 'konselor' : 'user';

    $titleOf = fn ($c) => $isCounselorSide ? ($c->counselor_label ?: $c->studentDisplayName()) : $c->title;
    $subOf = function ($c) use ($mode) {
        $t = optional($c->last_message_at ?? $c->created_at)->diffForHumans();
        if ($mode === 'konselor') return ($c->counselor?->displayName() ?? 'Konselor').' · '.$t;
        if ($mode === 'counselor') return $c->studentDisplayName().' · '.$t;
        return $t;
    };
    $unreadOf = fn ($c) => $mode === 'konselor' ? $c->unreadForUser() : ($mode === 'counselor' ? $c->unreadForCounselor() : 0);

    $route = fn ($name, $params = []) => route(($isCounselorSide ? 'counselor.' : 'student.').$name, $params);
    $listUrl = $isCounselorSide ? route('counselor.chats') : route($isBot ? 'student.bot' : 'student.counselors');

    $cfg = [
        'own' => $own,
        'type' => $mode,
        'activeId' => $active?->id,
        'lastTheirs' => $active ? (int) ($messages->where('sender_type', '!=', $own === 'user' ? 'user' : 'konselor')->max('id') ?? 0) : 0,
        'sendUrl' => $route('chat.send', ['conversation' => '__ID__']),
        'pollUrl' => $route('chat.poll', ['conversation' => '__ID__']),
        'renameUrl' => $route('chat.rename', ['conversation' => '__ID__']),
        'deleteUrl' => $route('chat.destroy', ['conversation' => '__ID__']),
        'storeUrl' => $isCounselorSide ? null : route('student.chat.store'),
        'listUrl' => $listUrl,
        'poll' => true,
        'deleteText' => $isCounselorSide
            ? 'Obrolan hanya disembunyikan dari inbox-mu. Riwayat mahasiswa tetap utuh, dan obrolan muncul lagi bila ia mengirim pesan baru.'
            : 'Seluruh pesan di obrolan ini akan terhapus permanen dari riwayatmu.',
    ];
    $showCompose = $isBot || $active;
    $suggestions = ['Aku lagi cemas soal tugas', 'Aku merasa kesepian akhir-akhir ini', 'Aku butuh ide buat menenangkan diri', 'Aku ingin cerita sesuatu'];
@endphp

<div class="chat" id="chat" data-cfg="{{ json_encode($cfg) }}">
    <aside class="chat-side">
        <header>
            <h2>{{ $isBot ? 'Riwayat Teman AI' : ($isCounselorSide ? 'Inbox Obrolan' : 'Riwayat Konselor') }}</h2>
            @unless ($isCounselorSide)
                <a class="btn btn-primary btn-sm" href="{{ $listUrl }}"><x-icon name="plus" /> Baru</a>
            @endunless
        </header>
        <ul class="hist">
            @forelse ($conversations as $c)
                @php $n = $unreadOf($c); @endphp
                <li data-id="{{ $c->id }}" data-title="{{ $titleOf($c) }}" class="{{ $active && $active->id === $c->id ? 'active' : '' }}">
                    <a href="{{ $listUrl }}?c={{ $c->id }}">
                        <span class="ttl">{{ $titleOf($c) }}</span>
                        <small>{{ $subOf($c) }}</small>
                    </a>
                    @if ($n && !($active && $active->id === $c->id))<span class="unread">{{ $n }}</span>@endif
                    <div class="acts">
                        <button type="button" class="mini-btn" data-act="rename" title="Ganti judul" aria-label="Ganti judul"><x-icon name="edit" /></button>
                        <button type="button" class="mini-btn del" data-act="delete" title="{{ $isCounselorSide ? 'Sembunyikan' : 'Hapus' }}" aria-label="Hapus"><x-icon name="trash" /></button>
                    </div>
                </li>
            @empty
                <li id="noHist" class="faint" style="padding:1rem;font-size:.85rem;display:block">
                    {{ $isCounselorSide ? 'Belum ada mahasiswa yang menghubungimu.' : 'Belum ada riwayat. Mulai obrolan pertamamu!' }}
                </li>
            @endforelse
        </ul>
    </aside>

    <section class="chat-main">
        <div class="chat-head">
            <button type="button" class="icon-btn only-mobile" data-side-toggle aria-label="Menu"><x-icon name="menu" /></button>
            <button type="button" class="icon-btn hist-toggle" data-hist-toggle aria-label="Riwayat"><x-icon name="clock" /></button>
            @if ($isBot)
                <span class="avatar sm" style="--c:var(--mint)">🤖</span>
            @elseif ($active)
                <span class="avatar sm" style="--c: {{ $isCounselorSide ? 'var(--accent)' : ($active->counselor?->accent ?? 'var(--accent)') }}">{{ $isCounselorSide ? '🕊' : ($active->counselor?->initials() ?? '?') }}</span>
            @endif
            <div class="grow">
                <h2 id="chatTitle">
                    @if ($active) {{ $titleOf($active) }}
                    @elseif ($isBot) Teman AI Feelora
                    @elseif ($isCounselorSide) Pilih obrolan
                    @else Pilih konselor sebaya @endif
                </h2>
                <small>
                    @if ($isBot) <span class="pill {{ config('services.openrouter.api_key') ? '' : 'off' }}" id="aiStatus">{{ config('services.openrouter.api_key') ? 'Hermes AI · OpenRouter dikonfigurasi' : 'Mode cadangan · OPENROUTER_API_KEY belum diatur' }}</span>
                    @elseif ($active && !$isCounselorSide) Konselor Sebaya · {{ $active->is_anonymous ? 'kamu tampil anonim ('.$active->anon_code.')' : 'identitasmu terlihat' }}
                    @elseif ($active) Dari: {{ $active->studentDisplayName() }}
                    @else Percakapan tersimpan di riwayat @endif
                </small>
            </div>
        </div>

        @if (! $isBot && ! $active && ! $isCounselorSide)
            {{-- Pemilih konselor --}}
            <div class="picker">
                <h2 class="display" style="font-size:1.8rem;margin-bottom:.4rem">Siapa yang ingin kamu ajak <em class="grad">ngobrol?</em></h2>
                <p class="muted" style="margin-bottom:1rem">Pilih salah satu. Kamu boleh tampil anonim — konselor hanya melihat kode acak.</p>
                <label class="check" style="margin-bottom:1.2rem"><input type="checkbox" id="anonToggle" checked> Obrolan anonim</label>
                <div class="cgrid">
                    @forelse ($counselors as $c)
                        <article class="cc card" data-counselor="{{ $c->id }}" tabindex="0">
                            <div class="avatar" style="--c: {{ $c->accent }}">{{ $c->initials() }}<span class="dot {{ $c->is_available ? '' : 'off' }}"></span></div>
                            <h3>{{ $c->displayName() }}</h3>
                            <div class="spec">{{ implode(' · ', array_slice($c->specialtyTags(), 0, 2)) ?: 'Konselor' }}</div>
                            <p>{{ \Illuminate\Support\Str::limit($c->bio ?: 'Siap mendengarkan ceritamu.', 90) }}</p>
                            <p style="margin-top:.7rem"><span class="chip">{{ $c->is_available ? '🟢 Menerima obrolan' : '⚪ Sedang penuh' }}</span></p>
                        </article>
                    @empty
                        <div class="empty" style="grid-column:1/-1"><div class="e">🌱</div>Belum ada konselor aktif.</div>
                    @endforelse
                </div>
            </div>
        @elseif ($isCounselorSide && ! $active)
            <div class="chat-empty"><div class="e" style="font-size:3rem">🫶</div><h2 class="display">Pilih obrolan</h2><p class="muted">Pilih percakapan di sebelah kiri untuk mulai membalas mahasiswa.</p></div>
        @else
            <div class="stream" id="stream">
                @if ($isBot && $messages->isEmpty())
                    <div class="chat-empty" id="chatEmpty">
                        <div class="orb"></div>
                        <h2 class="display">Hai, aku <em class="grad">Teman AI</em></h2>
                        <p class="muted">Ceritakan apa saja. Aku dengerin tanpa menghakimi. Untuk hal serius, aku akan mengarahkanmu ke manusia.</p>
                        <div class="sugg">@foreach ($suggestions as $s)<button type="button" data-sugg="{{ $s }}">{{ $s }}</button>@endforeach</div>
                    </div>
                @endif
                @foreach ($messages as $m)
                    @php $p = $m->toPayload(); $mine = $m->sender_type === $own; @endphp
                    <div class="msg {{ $mine ? 'mine' : 'theirs' }} {{ $p['urgent'] && $mine ? 'urgent' : '' }}" data-id="{{ $m->id }}">
                        <div class="bubble">{{ $m->body }}</div>
                        <time>{{ $p['time'] }}</time>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($showCompose)
            <form class="compose" id="composer" autocomplete="off">
                <textarea id="msgInput" rows="1" maxlength="2000" placeholder="{{ $isBot ? 'Tulis ceritamu di sini…' : 'Ketik pesan…' }}" aria-label="Pesan"></textarea>
                <button class="send" id="sendBtn" type="submit" aria-label="Kirim"><x-icon name="send" /></button>
            </form>
        @endif
    </section>
</div>
@push('scripts')
<script src="{{ asset('js/chat.js') }}?v={{ @filemtime(public_path('js/chat.js')) }}"></script>
@endpush
