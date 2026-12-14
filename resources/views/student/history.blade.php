@extends('layouts.app')
@section('title', 'Riwayat Akun')
@section('heading')Riwayat <em class="grad">akunmu</em>@endsection
@section('sub', 'Surat balasan, obrolan, dan catatan moodmu ada di sini.')

@section('content')
<nav class="tabs" aria-label="Tab riwayat">
    <a href="?tab=surat" class="{{ $tab === 'surat' ? 'on' : '' }}">💌 Surat ({{ $letters->count() }})</a>
    <a href="?tab=obrolan" class="{{ $tab === 'obrolan' ? 'on' : '' }}">💬 Obrolan ({{ $conversations->count() }})</a>
    <a href="?tab=mood" class="{{ $tab === 'mood' ? 'on' : '' }}">🌈 Mood</a>
</nav>

@if ($tab === 'surat')
    <div class="stack">
        @forelse ($letters as $l)
            <article class="card letter-card" id="surat-{{ $l->id }}">
                <header>
                    <div>
                        <h3>{{ $l->subject }}</h3>
                        <div class="meta"><span>#{{ $l->code }}</span><span>{{ $l->created_at->translatedFormat('d M Y, H:i') }}</span>@if ($l->mood)<span>{{ \App\Models\MoodLog::MOODS[$l->mood]['emoji'] ?? '' }} {{ \App\Models\MoodLog::MOODS[$l->mood]['label'] ?? '' }}</span>@endif</div>
                    </div>
                    <div style="display:flex;gap:.4rem;align-items:center">
                        @if (in_array($l->id, $newReplies, true))<span class="badge new">Baru</span>@endif
                        <span class="badge {{ $l->status }}">{{ $l->statusLabel() }}</span>
                    </div>
                </header>
                <p class="body">{{ $l->body }}</p>

                @if ($l->status === 'dijawab')
                    <div class="reply">
                        <h4>Surat balasan</h4>
                        <p>{{ $l->reply }}</p>
                        <div class="sig">— {{ $l->answeredBy?->displayName() ?? 'Konselor' }} · {{ $l->answered_at?->translatedFormat('d M Y, H:i') }}</div>
                        @if ($l->answered_by)
                            <div class="rate-row">Nilai balasan ini:
                                <span class="rate" data-url="{{ route('student.rating') }}" data-type="letter" data-id="{{ $l->id }}" data-stars="{{ $letterRatings[$l->id] ?? 0 }}">
                                    @for ($i = 1; $i <= 5; $i++)<button type="button" aria-label="{{ $i }} bintang">★</button>@endfor
                                </span>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="waiting"><span class="typing-dots"><i></i><i></i><i></i></span> Menunggu konselor membaca suratmu…</div>
                @endif
            </article>
        @empty
            <div class="card empty"><div class="e">✉️</div>Belum ada surat. <a href="{{ route('student.letter.create') }}" style="color:var(--accent);font-weight:700">Tulis yang pertama →</a></div>
        @endforelse
    </div>

@elseif ($tab === 'obrolan')
    <div class="stack" id="histList">
        @forelse ($conversations as $c)
            <div class="card hist-item" data-id="{{ $c->id }}" data-title="{{ $c->title }}">
                <span style="font-size:1.5rem">{{ $c->type === 'bot' ? '🤖' : '🫶' }}</span>
                <a class="grow" href="{{ route($c->type === 'bot' ? 'student.bot' : 'student.counselors', ['c' => $c->id]) }}">
                    <div class="t">{{ $c->title }}</div>
                    <small>{{ $c->type === 'bot' ? 'Teman AI' : 'Konselor: '.($c->counselor?->displayName() ?? '—') }} · {{ $c->messages_count }} pesan · {{ optional($c->last_message_at ?? $c->created_at)->diffForHumans() }}</small>
                </a>
                @if ($c->type === 'konselor' && $c->counselor_replied)
                    <span class="rate" title="Nilai konselor" data-url="{{ route('student.rating') }}" data-type="conversation" data-id="{{ $c->id }}" data-stars="{{ $chatRatings[$c->id] ?? 0 }}">
                        @for ($i = 1; $i <= 5; $i++)<button type="button" aria-label="{{ $i }} bintang">★</button>@endfor
                    </span>
                @endif
                <button class="mini-btn" data-hact="rename" title="Ganti judul"><x-icon name="edit" /></button>
                <button class="mini-btn del" data-hact="delete" title="Hapus"><x-icon name="trash" /></button>
            </div>
        @empty
            <div class="card empty"><div class="e">💬</div>Belum ada obrolan.</div>
        @endforelse
    </div>
    @push('scripts')
    <script>
    (function(){
      var F=window.Feelora, list=document.getElementById('histList'); if(!list) return;
      var base={!! json_encode(url('/app/chat')) !!};
      list.addEventListener('click', async function(e){
        var b=e.target.closest('[data-hact]'); if(!b) return;
        var row=b.closest('[data-id]'), id=row.dataset.id;
        if(b.dataset.hact==='rename'){
          var t=row.querySelector('.t'), old=row.dataset.title;
          var inp=document.createElement('input'); inp.className='input'; inp.value=old; inp.maxLength=120; inp.style.maxWidth='320px';
          t.replaceWith(inp); inp.focus(); inp.select();
          var done=false, fin=async function(save){ if(done) return; done=true; var v=inp.value.trim();
            var n=document.createElement('div'); n.className='t'; n.textContent=old; inp.replaceWith(n);
            if(!save||!v||v===old) return;
            try{ var r=await F.api(base+'/'+id,{method:'PATCH',body:{title:v}}); n.textContent=r.title; row.dataset.title=r.title; F.toast('Judul diperbarui ✏️'); }catch(err){ F.toast(err.message,'error'); } };
          inp.addEventListener('keydown',function(ev){ if(ev.key==='Enter') fin(true); if(ev.key==='Escape') fin(false); });
          inp.addEventListener('blur',function(){ fin(true); });
        } else {
          var ok=await F.confirm({title:'Hapus obrolan ini?',text:'Seluruh pesan di obrolan ini akan terhapus permanen.',ok:'Hapus'});
          if(!ok) return;
          try{ await F.api(base+'/'+id,{method:'DELETE'}); row.remove(); F.toast('Obrolan dihapus 🗑️'); }catch(err){ F.toast(err.message,'error'); }
        }
      });
    })();
    </script>
    @endpush

@else
    <div class="stack">
        @forelse ($moodLogs as $m)
            <div class="card hist-item"><span style="font-size:1.6rem">{{ \App\Models\MoodLog::MOODS[$m->mood]['emoji'] ?? '•' }}</span>
                <div class="grow"><div class="t">{{ \App\Models\MoodLog::MOODS[$m->mood]['label'] ?? $m->mood }}</div><small>{{ $m->logged_on->translatedFormat('l, d M Y') }}</small></div></div>
        @empty
            <div class="card empty"><div class="e">🌈</div>Belum ada catatan mood. Coba check-in dari Beranda.</div>
        @endforelse
    </div>
@endif
@push('scripts')
<script src="{{ asset('js/rating.js') }}?v={{ @filemtime(public_path('js/rating.js')) }}"></script>
@endpush
@endsection