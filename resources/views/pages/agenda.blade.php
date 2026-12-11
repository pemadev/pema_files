@extends('layouts.app')

@section('title', 'Agenda - PT PEMA')
@section('meta_description', 'Agenda kegiatan dan acara PT Pembangunan Aceh (PEMA) — Informasi jadwal kegiatan perusahaan.')

@php
    $filterAktif = (string) request('filter');
    $cari = (string) request('search');
    $tabFilter = [
        ''         => ['Semua', 'fi-rs-apps'],
        'upcoming' => ['Akan Datang', 'fi-rs-time-fast'],
        'past'     => ['Telah Dilaksanakan', 'fi-rs-calendar-check'],
    ];
    $jumlah = $jumlah ?? [];

    // Sorotan agenda terdekat hanya di halaman pertama tanpa pencarian/filter
    $tampilSorotan = isset($terdekat) && $terdekat && $cari === '' && $filterAktif === '' && $agendaList->currentPage() === 1;

    $koleksi = $agendaList->getCollection();
    if ($tampilSorotan) {
        $koleksi = $koleksi->reject(fn ($a) => $a->id === $terdekat->id);
    }
    // Kelompokkan agenda per bulan (urutan mengikuti hasil query)
    $perBulan = $koleksi->groupBy(fn ($a) => $a->date->format('Y-m'));

    $petaUrl = function ($a) {
        if ($a->latitude && $a->longitude) {
            return 'https://www.google.com/maps?q=' . $a->latitude . ',' . $a->longitude;
        }
        return $a->location ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($a->location) : null;
    };
    $kalenderUrl = fn ($a) => 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action'   => 'TEMPLATE',
        'text'     => $a->title,
        'dates'    => $a->date->format('Ymd') . '/' . $a->date->copy()->addDay()->format('Ymd'),
        'details'  => Str::limit((string) $a->description, 500),
        'location' => (string) $a->location,
    ]);
@endphp

@section('content')
<!-- Page Header -->
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">
                    <i class="fi fi-rs-calendar flex"></i> Kegiatan
                </span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">
                <span class="gradient-gold">Agenda</span> Kegiatan
            </h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">
                Jadwal kegiatan dan acara PT Pembangunan Aceh (PEMA) yang akan datang maupun yang telah dilaksanakan.
            </p>
            @if(!empty($jumlah))
                <div class="ag-hstat animate-fade-in-up delay-300">
                    <span><b>{{ $jumlah['upcoming'] ?? 0 }}</b> akan datang</span>
                    <span><b>{{ $jumlah['past'] ?? 0 }}</b> telah dilaksanakan</span>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="ag-wrap">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Sorotan: agenda terdekat --}}
        @if($tampilSorotan)
            @php
                $t = $terdekat;
                $tHariIni = $t->date->isToday();
            @endphp
            <article class="ag-feat" x-data="{
                    target: new Date('{{ $t->date->format('Y-m-d') }}T00:00:00').getTime(),
                    d: 0, h: 0, m: 0, s: 0,
                    tick() {
                        let x = Math.max(0, this.target - Date.now()) / 1000;
                        this.d = Math.floor(x / 86400); x %= 86400;
                        this.h = Math.floor(x / 3600); x %= 3600;
                        this.m = Math.floor(x / 60); this.s = Math.floor(x % 60);
                    },
                    z(n) { return String(n).padStart(2, '0'); }
                }" x-init="tick(); setInterval(() => tick(), 1000)">
                <div class="ag-feat__main">
                    <span class="ag-feat__tag">
                        @if($tHariIni)
                            <span class="ag-pulse"></span> Berlangsung Hari Ini
                        @else
                            <i class="fi fi-rs-star"></i> Agenda Terdekat
                        @endif
                    </span>
                    <h2 class="ag-feat__title font-heading">{{ $t->title }}</h2>
                    @if($t->description)
                        <p class="ag-feat__desc">{{ $t->description }}</p>
                    @endif
                    <div class="ag-feat__meta">
                        <span><i class="fi fi-rs-calendar"></i> {{ $t->date->translatedFormat('l, d F Y') }}</span>
                        @if($t->location)<span><i class="fi fi-rs-marker"></i> {{ $t->location }}</span>@endif
                    </div>
                    <div class="ag-feat__act">
                        <a href="{{ $kalenderUrl($t) }}" target="_blank" rel="noopener" class="ag-fbtn ag-fbtn--gold"><i class="fi fi-rs-calendar-plus"></i> Simpan ke Kalender</a>
                        @if($u = $petaUrl($t))
                            <a href="{{ $u }}" target="_blank" rel="noopener" class="ag-fbtn"><i class="fi fi-rs-map-marker"></i> Lihat Peta</a>
                        @endif
                    </div>
                </div>

                <div class="ag-feat__side">
                    <div class="ag-feat__date">
                        <small>{{ $t->date->translatedFormat('l') }}</small>
                        <strong>{{ $t->date->format('d') }}</strong>
                        <span>{{ $t->date->translatedFormat('F Y') }}</span>
                    </div>
                    @unless($tHariIni)
                        <div class="ag-cd" aria-label="Hitung mundur">
                            <div><b x-text="d">{{ (int) today()->diffInDays($t->date) }}</b><small>Hari</small></div>
                            <div><b x-text="z(h)">00</b><small>Jam</small></div>
                            <div><b x-text="z(m)">00</b><small>Menit</small></div>
                            <div><b x-text="z(s)">00</b><small>Detik</small></div>
                        </div>
                    @endunless
                </div>
            </article>
        @endif

        {{-- Pencarian & filter --}}
        <div class="ag-tools">
            <form method="GET" action="{{ url()->current() }}" class="ag-search" x-data>
                @if($filterAktif)<input type="hidden" name="filter" value="{{ $filterAktif }}">@endif
                <i class="fi fi-rs-search"></i>
                <input type="text" name="search" placeholder="Cari judul agenda..." value="{{ $cari }}" @input.debounce.700ms="$el.form.requestSubmit()" autocomplete="off">
                @if($cari !== '')
                    <a href="{{ url()->current() . ($filterAktif ? '?filter=' . $filterAktif : '') }}" class="ag-search__x" aria-label="Hapus pencarian"><i class="fi fi-rs-cross-small"></i></a>
                @endif
            </form>

            <nav class="ag-seg" aria-label="Filter agenda">
                @foreach($tabFilter as $val => [$label, $ikon])
                    <a href="{{ url()->current() . (($q = http_build_query(array_filter(['filter' => $val, 'search' => $cari]))) ? '?' . $q : '') }}"
                       class="ag-seg__item {{ $filterAktif === (string) $val ? 'is-active' : '' }}">
                        <i class="fi {{ $ikon }}"></i>
                        <span>{{ $label }}</span>
                        @isset($jumlah[$val])<em>{{ $jumlah[$val] }}</em>@endisset
                    </a>
                @endforeach
            </nav>
        </div>

        @if($cari !== '' || $filterAktif !== '')
            <p class="ag-result">
                Menampilkan <b>{{ $agendaList->total() }}</b> agenda
                @if($cari !== '') untuk "<b>{{ $cari }}</b>"@endif
                · <a href="{{ url()->current() }}">Hapus filter</a>
            </p>
        @endif

        @if($agendaList->count() > 0)
            <div class="ag-timeline">
                @foreach($perBulan as $bulan => $items)
                    <div class="ag-month">
                        <span class="ag-month__dot"></span>
                        <h2 class="font-heading">{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</h2>
                        <span class="ag-month__n">{{ $items->count() }} agenda</span>
                    </div>

                    <div class="ag-list">
                        @foreach($items as $agenda)
                            @php
                                $tgl = $agenda->date;
                                $hariIni = $tgl->isToday();
                                $lewat = !$hariIni && $tgl->isPast();
                                $status = $hariIni ? 'today' : ($lewat ? 'past' : 'up');
                                $peta = $petaUrl($agenda);
                            @endphp
                            <article class="ag-item ag-item--{{ $status }}" style="--d: {{ $loop->index * 70 }}ms">
                                <div class="ag-date">
                                    <span class="ag-date__wd">{{ $tgl->translatedFormat('D') }}</span>
                                    <strong>{{ $tgl->format('d') }}</strong>
                                    <span class="ag-date__my">{{ $tgl->translatedFormat('M Y') }}</span>
                                </div>

                                <div class="ag-body">
                                    <div class="ag-top">
                                        @if($status === 'today')
                                            <span class="ag-status ag-status--today"><span class="ag-pulse"></span> Hari Ini</span>
                                        @elseif($status === 'up')
                                            @php $sisa = (int) today()->diffInDays($tgl); @endphp
                                            <span class="ag-status ag-status--up"><i class="fi fi-rs-time-fast"></i> Akan Datang</span>
                                            <span class="ag-when"><i class="fi fi-rs-hourglass-end"></i> {{ $sisa <= 1 ? 'Besok' : ($sisa <= 60 ? $sisa . ' hari lagi' : $tgl->diffForHumans(today(), ['syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW, 'parts' => 1])) }}</span>
                                        @else
                                            <span class="ag-status ag-status--past"><i class="fi fi-rs-check"></i> Selesai</span>
                                        @endif
                                    </div>

                                    <h3 class="ag-title font-heading">{{ $agenda->title }}</h3>

                                    @if($agenda->description)
                                        <p class="ag-desc">{{ $agenda->description }}</p>
                                    @endif

                                    <div class="ag-foot">
                                        <div class="ag-meta">
                                            <span><i class="fi fi-rs-calendar"></i> {{ $tgl->translatedFormat('l, d F Y') }}</span>
                                            @if($agenda->location)
                                                <span><i class="fi fi-rs-marker"></i> {{ $agenda->location }}</span>
                                            @endif
                                        </div>
                                        <div class="ag-actions">
                                            @if($peta)
                                                <a href="{{ $peta }}" target="_blank" rel="noopener" class="ag-act"><i class="fi fi-rs-map-marker"></i> Peta</a>
                                            @endif
                                            @if($status !== 'past')
                                                <a href="{{ $kalenderUrl($agenda) }}" target="_blank" rel="noopener" class="ag-act ag-act--primary"><i class="fi fi-rs-calendar-plus"></i> Simpan ke Kalender</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>

            @if($agendaList->hasPages())
                @php
                    $hal = $agendaList->currentPage();
                    $akhir = $agendaList->lastPage();
                    $nomor = collect(range(max(1, $hal - 2), min($akhir, $hal + 2)));
                @endphp
                <nav class="ag-pager" aria-label="Navigasi halaman agenda">
                    @if($agendaList->onFirstPage())
                        <span class="ag-pg ag-pg--nav is-disabled"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></span>
                    @else
                        <a href="{{ $agendaList->previousPageUrl() }}" class="ag-pg ag-pg--nav"><i class="fi fi-rs-angle-left"></i> <span>Sebelumnya</span></a>
                    @endif
                    <div class="ag-pg__nums">
                        @if($nomor->first() > 1)
                            <a href="{{ $agendaList->url(1) }}" class="ag-pg">1</a>
                            @if($nomor->first() > 2)<span class="ag-pg__dots">…</span>@endif
                        @endif
                        @foreach($nomor as $n)
                            @if($n === $hal)
                                <span class="ag-pg is-active" aria-current="page">{{ $n }}</span>
                            @else
                                <a href="{{ $agendaList->url($n) }}" class="ag-pg">{{ $n }}</a>
                            @endif
                        @endforeach
                        @if($nomor->last() < $akhir)
                            @if($nomor->last() < $akhir - 1)<span class="ag-pg__dots">…</span>@endif
                            <a href="{{ $agendaList->url($akhir) }}" class="ag-pg">{{ $akhir }}</a>
                        @endif
                    </div>
                    @if($agendaList->hasMorePages())
                        <a href="{{ $agendaList->nextPageUrl() }}" class="ag-pg ag-pg--nav"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></a>
                    @else
                        <span class="ag-pg ag-pg--nav is-disabled"><span>Selanjutnya</span> <i class="fi fi-rs-angle-right"></i></span>
                    @endif
                </nav>
            @endif
        @elseif(!$tampilSorotan)
            <div class="ag-empty">
                <span class="ag-empty__icon"><i class="fi fi-rs-calendar"></i></span>
                <h3 class="font-heading">{{ $cari !== '' || $filterAktif !== '' ? 'Agenda tidak ditemukan' : 'Belum Ada Agenda' }}</h3>
                <p>{{ $cari !== '' || $filterAktif !== '' ? 'Tidak ada agenda yang sesuai dengan pencarian atau filter Anda.' : 'Belum ada agenda kegiatan yang tersedia. Silakan kunjungi halaman ini kembali di lain waktu.' }}</p>
                @if($cari !== '' || $filterAktif !== '')
                    <a href="{{ url()->current() }}" class="ag-btn">Lihat semua agenda <i class="fi fi-rs-arrow-right"></i></a>
                @endif
            </div>
        @endif
    </div>
</section>

@push('styles')
<style>
    :root { --ag-ease: cubic-bezier(.22, 1, .36, 1); }
    .ag-wrap i.fi, .ag-hstat i.fi { display: inline-flex; line-height: 1; }
    .ag-wrap { background: #f6f8fb; padding: 2.5rem 0 5rem; }
    @media (min-width: 1024px) { .ag-wrap { padding: 3rem 0 6rem; } }

    /* Statistik kecil di header */
    .ag-hstat { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.4rem; }
    .ag-hstat span { display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .85rem; border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); font-size: .82rem; color: rgba(255,255,255,.75); }
    .ag-hstat b { color: #e8bf4a; font-weight: 700; }

    /* ===== Sorotan ===== */
    .ag-feat { position: relative; overflow: hidden; isolation: isolate; display: grid; gap: 1.5rem; margin-bottom: 2rem; padding: 1.6rem; border-radius: 1.6rem; color: #fff;
               background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 30px 60px -36px rgba(4,44,87,.85);
               animation: agMuncul .7s var(--ag-ease) both; }
    @media (min-width: 768px) { .ag-feat { grid-template-columns: minmax(0, 1fr) 260px; align-items: center; padding: 2rem 2.2rem; } }
    .ag-feat::before { content: ''; position: absolute; z-index: -1; right: -70px; bottom: -70px; width: 320px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .09; animation: agSpin 60s linear infinite; }
    .ag-feat::after { content: ''; position: absolute; z-index: -1; left: -100px; top: -140px; width: 340px; height: 340px; border-radius: 50%; background: radial-gradient(circle, rgba(10,106,201,.6), transparent 70%); filter: blur(12px); }
    @keyframes agSpin { to { transform: rotate(360deg); } }
    .ag-feat__tag { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .8rem; border-radius: 999px; background: rgba(232,191,74,.14); border: 1px solid rgba(232,191,74,.3); color: #e8bf4a; font-size: .74rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .ag-feat__title { margin-top: .9rem; font-size: clamp(1.3rem, 2.4vw, 1.75rem); font-weight: 700; line-height: 1.3; letter-spacing: -.01em; }
    .ag-feat__desc { margin-top: .5rem; max-width: 36rem; font-size: .92rem; line-height: 1.7; color: rgba(255,255,255,.72); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .ag-feat__meta { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1rem; }
    .ag-feat__meta span { display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .75rem; border-radius: 10px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); font-size: .8rem; color: rgba(255,255,255,.85); }
    .ag-feat__meta i { color: #e8bf4a; font-size: 12px; }
    .ag-feat__act { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.4rem; }
    .ag-fbtn { display: inline-flex; align-items: center; gap: .5rem; height: 44px; padding: 0 1.2rem; border-radius: 12px; font-size: .85rem; font-weight: 600; color: #fff; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); transition: background-color .3s, transform .4s var(--ag-ease); }
    .ag-fbtn:hover { background: rgba(255,255,255,.18); transform: translate3d(0,-2px,0); }
    .ag-fbtn--gold { background: linear-gradient(135deg, #e8bf4a, #d4a73a); border-color: transparent; color: #042c57; box-shadow: 0 14px 28px -16px rgba(232,191,74,.9); }
    .ag-fbtn--gold:hover { background: linear-gradient(135deg, #f0cb5c, #dcb043); }

    .ag-feat__side { display: flex; flex-direction: column; align-items: center; gap: 1rem; }
    .ag-feat__date { width: 100%; max-width: 220px; display: flex; flex-direction: column; align-items: center; padding: 1rem; border-radius: 1.2rem; line-height: 1; background: #fff; color: #042c57; border-bottom: 4px solid #d4a73a; box-shadow: 0 20px 40px -22px rgba(0,0,0,.6); }
    .ag-feat__date small { font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #c99a3e; }
    .ag-feat__date strong { margin: .35rem 0; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 3.2rem; font-weight: 800; letter-spacing: -.03em; }
    .ag-feat__date span { font-size: .78rem; font-weight: 600; color: #64748b; }
    .ag-cd { width: 100%; max-width: 260px; display: grid; grid-template-columns: repeat(4, 1fr); gap: .4rem; }
    .ag-cd div { display: flex; flex-direction: column; align-items: center; padding: .55rem .2rem; border-radius: 12px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
    .ag-cd b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; font-variant-numeric: tabular-nums; }
    .ag-cd small { margin-top: .15rem; font-size: .6rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: rgba(255,255,255,.55); }

    /* ===== Pencarian & filter ===== */
    .ag-tools { position: sticky; top: 5.25rem; z-index: 15; display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; padding: .5rem; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); border: 1px solid #e8edf3; border-radius: 1.1rem; box-shadow: 0 14px 34px -24px rgba(4,44,87,.4); }
    .ag-search { position: relative; flex: 1 1 240px; display: flex; align-items: center; min-width: 0; }
    .ag-search > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .ag-search input { width: 100%; height: 44px; padding: 0 2.4rem 0 2.5rem; border: 1.5px solid transparent; border-radius: .8rem; background: #f4f7fb; outline: none; font-size: .9rem; color: #0f172a; transition: border-color .2s, background-color .2s, box-shadow .2s; }
    .ag-search input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .ag-search:focus-within > i { color: #0A6AC9; }
    .ag-search__x { position: absolute; right: .5rem; width: 28px; height: 28px; border-radius: 8px; display: grid; place-items: center; color: #94a3b8; transition: background-color .2s, color .2s; }
    .ag-search__x:hover { background: #fee2e2; color: #dc2626; }
    .ag-seg { display: flex; gap: .25rem; padding: .25rem; border-radius: .9rem; background: #f4f7fb; overflow-x: auto; scrollbar-width: none; }
    .ag-seg::-webkit-scrollbar { display: none; }
    .ag-seg__item { display: inline-flex; align-items: center; gap: .4rem; height: 36px; padding: 0 .85rem; border-radius: .7rem; white-space: nowrap; font-size: .8rem; font-weight: 600; color: #64748b; transition: background-color .25s, color .25s, box-shadow .25s; }
    .ag-seg__item i { font-size: 12px; }
    .ag-seg__item em { font-style: normal; font-size: .68rem; font-weight: 700; padding: .1rem .45rem; border-radius: 999px; background: #e2e8f0; color: #64748b; transition: background-color .25s, color .25s; }
    .ag-seg__item:hover { color: #0f172a; }
    .ag-seg__item.is-active { background: #fff; color: #042c57; box-shadow: 0 4px 12px -6px rgba(4,44,87,.35); }
    .ag-seg__item.is-active em { background: #042c57; color: #fff; }
    @media (max-width: 640px) { .ag-tools { position: static; } .ag-seg { width: 100%; } .ag-seg__item { flex: 1; justify-content: center; } .ag-seg__item i { display: none; } }
    .ag-result { margin-top: 1rem; font-size: .85rem; color: #64748b; }
    .ag-result b { color: #0f172a; }
    .ag-result a { color: #0A6AC9; font-weight: 600; }

    /* ===== Timeline ===== */
    .ag-timeline { position: relative; }
    @media (min-width: 768px) {
        .ag-timeline { padding-left: 1.6rem; }
        .ag-timeline::before { content: ''; position: absolute; left: 5px; top: 2.6rem; bottom: .5rem; width: 2px; border-radius: 2px; background: linear-gradient(180deg, #d4a73a, #dbe3ee 25%, #e8edf3); }
    }
    .ag-month { position: relative; display: flex; align-items: center; gap: .75rem; margin: 2.2rem 0 1rem; }
    .ag-month__dot { width: 12px; height: 12px; border-radius: 9999px; background: #d4a73a; box-shadow: 0 0 0 4px rgba(212,167,58,.2); flex-shrink: 0; }
    @media (min-width: 768px) { .ag-month__dot { position: absolute; left: calc(-1.6rem); } }
    .ag-month h2 { font-size: 1.1rem; font-weight: 700; color: #042c57; white-space: nowrap; }
    .ag-month__n { font-size: .72rem; font-weight: 600; padding: .2rem .6rem; border-radius: 999px; background: #fff; border: 1px solid #e8edf3; color: #94a3b8; }

    /* ===== Kartu agenda ===== */
    .ag-list { display: flex; flex-direction: column; gap: 1rem; }
    .ag-item { position: relative; isolation: isolate; display: flex; gap: 1.1rem; padding: 1rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.35rem; box-shadow: 0 1px 2px rgba(16,24,40,.04);
               transform: translate3d(0,0,0); backface-visibility: hidden;
               animation: agMuncul .6s var(--ag-ease) both; animation-delay: var(--d, 0ms);
               transition: transform .55s var(--ag-ease), border-color .4s ease; }
    .ag-item::after { content: ''; position: absolute; inset: 0; z-index: -1; border-radius: inherit; box-shadow: 0 26px 50px -28px rgba(4,44,87,.5); opacity: 0; transition: opacity .55s var(--ag-ease); pointer-events: none; }
    .ag-item::before { content: ''; position: absolute; left: 0; top: 1.1rem; bottom: 1.1rem; width: 3px; border-radius: 0 3px 3px 0; background: var(--st, transparent); }
    .ag-item:hover { transform: translate3d(0,-4px,0); border-color: #dbe7f5; }
    .ag-item:hover::after { opacity: 1; }
    @keyframes agMuncul { from { opacity: 0; translate: 0 16px; } to { opacity: 1; translate: 0 0; } }
    @media (min-width: 640px) { .ag-item { padding: 1.15rem 1.25rem; gap: 1.35rem; } }
    @media (hover: none) { .ag-item:hover { transform: none; } }
    .ag-item--up { --st: #0A6AC9; }
    .ag-item--today { --st: #d4a73a; border-color: #f3e2b5; background: linear-gradient(180deg, #fffdf7, #fff); }
    .ag-item--past { background: #fcfdfe; }

    .ag-date { width: 80px; flex-shrink: 0; align-self: flex-start; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: .75rem .25rem; border-radius: 1rem; line-height: 1;
               background: linear-gradient(160deg, #042c57, #0A6AC9); color: #fff; border-bottom: 3px solid #d4a73a; transition: transform .55s var(--ag-ease); }
    .ag-item:hover .ag-date { transform: scale(1.04); }
    .ag-date strong { font-size: 1.9rem; font-weight: 800; font-family: 'Plus Jakarta Sans', sans-serif; margin: .3rem 0; }
    .ag-date__wd { font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #e8bf4a; }
    .ag-date__my { font-size: .66rem; font-weight: 600; color: rgba(255,255,255,.75); text-transform: uppercase; letter-spacing: .03em; }
    .ag-item--today .ag-date { background: linear-gradient(160deg, #b7862a, #e8bf4a); border-bottom-color: #042c57; }
    .ag-item--today .ag-date__wd { color: #042c57; }
    .ag-item--past .ag-date { position: relative; overflow: hidden; isolation: isolate; background: linear-gradient(160deg, #1e5a96 0%, #2f7fc4 60%, #5aa3dd 100%); color: #fff; border-bottom-color: #d4a73a; box-shadow: 0 10px 22px -14px rgba(30,90,150,.75); }
    .ag-item--past .ag-date::before { content: ''; position: absolute; z-index: -1; right: -14px; top: -14px; width: 46px; height: 46px; border-radius: 50%; background: rgba(255,255,255,.14); }
    .ag-item--past .ag-date__wd { color: #fde68a; }
    .ag-item--past .ag-date__my { color: rgba(255,255,255,.85); }

    .ag-body { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .ag-top { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .ag-status { display: inline-flex; align-items: center; gap: .35rem; padding: .25rem .65rem; border-radius: 9999px; font-size: .71rem; font-weight: 700; }
    .ag-status i { font-size: 11px; }
    .ag-status--up { background: #eef4fc; color: #0A6AC9; }
    .ag-status--today { background: #fdf6e7; color: #a16207; }
    .ag-status--past { background: #f1f5f9; color: #64748b; }
    .ag-pulse { width: 7px; height: 7px; border-radius: 9999px; background: #d4a73a; animation: agPulse 1.4s ease-out infinite; }
    @keyframes agPulse { 0% { box-shadow: 0 0 0 0 rgba(212,167,58,.6); } 100% { box-shadow: 0 0 0 8px rgba(212,167,58,0); } }
    .ag-when { display: inline-flex; align-items: center; gap: .3rem; font-size: .74rem; font-weight: 600; color: #94a3b8; }
    .ag-when i { font-size: 10px; }

    .ag-title { margin-top: .55rem; font-size: 1.06rem; font-weight: 700; line-height: 1.4; color: #0f172a; transition: color .3s; }
    .ag-item:hover .ag-title { color: #0A6AC9; }
    .ag-item--past .ag-title { color: #334155; }
    .ag-desc { margin-top: .35rem; font-size: .87rem; line-height: 1.65; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .ag-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin-top: .9rem; padding-top: .85rem; border-top: 1px dashed #e8edf3; }
    .ag-meta { display: flex; flex-wrap: wrap; gap: .4rem; font-size: .77rem; color: #475569; }
    .ag-meta span { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .6rem; border-radius: 8px; background: #f6f8fb; }
    .ag-meta i { font-size: 11px; color: #0A6AC9; }
    .ag-actions { display: flex; flex-wrap: wrap; gap: .45rem; }
    .ag-act { display: inline-flex; align-items: center; gap: .4rem; height: 36px; padding: 0 .85rem; border-radius: 10px; background: #fff; border: 1px solid #dbe3ee; color: #334155; font-size: .77rem; font-weight: 600; transition: border-color .25s, color .25s, background-color .25s, box-shadow .25s; }
    .ag-act i { font-size: 12px; }
    .ag-act:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .ag-act--primary { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
    .ag-act--primary:hover { background: #0857a6; color: #fff; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }

    @media (max-width: 520px) {
        .ag-item { flex-direction: column; }
        .ag-date { flex-direction: row; gap: .5rem; width: auto; align-self: stretch; padding: .6rem .9rem; justify-content: flex-start; }
        .ag-date strong { font-size: 1.4rem; margin: 0; }
        .ag-actions { width: 100%; } .ag-act { flex: 1; justify-content: center; }
    }

    /* ===== Halaman ===== */
    .ag-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .75rem; margin-top: 3rem; }
    .ag-pg__nums { display: flex; align-items: center; gap: .35rem; }
    .ag-pg { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-width: 42px; height: 42px; padding: 0 .75rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #334155; font-size: .875rem; font-weight: 600; transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s; }
    .ag-pg i { font-size: 12px; }
    a.ag-pg:hover { border-color: #0A6AC9; color: #0A6AC9; box-shadow: 0 8px 18px -12px rgba(10,106,201,.6); }
    .ag-pg.is-active { background: #0A6AC9; border-color: #0A6AC9; color: #fff; box-shadow: 0 10px 20px -10px rgba(10,106,201,.7); }
    .ag-pg.is-disabled { opacity: .45; cursor: not-allowed; }
    .ag-pg--nav { padding: 0 1rem; }
    .ag-pg__dots { color: #94a3b8; padding: 0 .25rem; }
    @media (max-width: 640px) { .ag-pg--nav span { display: none; } }

    /* ===== Kosong ===== */
    .ag-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 44px; padding: 0 1.4rem; border-radius: .8rem; background: #0A6AC9; color: #fff; font-size: .875rem; font-weight: 600; transition: background-color .2s, box-shadow .2s; }
    .ag-btn:hover { background: #0857a6; box-shadow: 0 10px 20px -12px rgba(10,106,201,.7); }
    .ag-empty { text-align: center; margin-top: 2rem; padding: 4rem 1rem; background: #fff; border: 1px dashed #d7e1ec; border-radius: 1.5rem; }
    .ag-empty__icon { width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 1.25rem; background: #eef4fc; color: #0A6AC9; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .ag-empty h3 { font-size: 1.2rem; font-weight: 700; color: #0f172a; }
    .ag-empty p { margin: .4rem auto 1.25rem; max-width: 28rem; font-size: .9rem; color: #64748b; }

    @media (prefers-reduced-motion: reduce) { .ag-feat::before { animation: none; } }
</style>
@endpush
@endsection
