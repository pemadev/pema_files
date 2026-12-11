@extends('admin.layouts.master')

@section('title', isset($agendum) ? 'Edit Agenda' : 'Tambah Agenda')
@section('page_title', isset($agendum) ? 'Edit Agenda' : 'Tambah Agenda')

@php
    $edit = isset($agendum);
    $judulAwal = old('title', $agendum->title ?? '');
    $tanggalAwal = old('date', $edit ? $agendum->date->format('Y-m-d') : '');
    $lokasiAwal = old('location', $agendum->location ?? '');
    $deskAwal = old('description', $agendum->description ?? '');
    // old('is_published') berupa "0"/"1" -> ubah ke boolean
    $publikAwal = filter_var(old('is_published', $agendum->is_published ?? true), FILTER_VALIDATE_BOOLEAN);
    // Titik peta lama (dari versi form sebelumnya) tetap dipakai selama nama lokasi tidak diubah
    $lokasiTersimpan = $edit ? (string) $agendum->location : '';
    $adaKoordinat = $edit && $agendum->latitude && $agendum->longitude;
@endphp

@push('styles')
<style>
    .af i.fi { display: inline-flex; line-height: 1; }
    [x-cloak] { display: none !important; }
    .af { display: flex; flex-direction: column; gap: 1.25rem; max-width: 74rem; margin: 0 auto; }

    /* ===== Hero ===== */
    .af-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem 1.7rem; border-radius: 1.5rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 24px 48px -30px rgba(4,44,87,.8); }
    .af-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .09; }
    .af-hero::after { content: ''; position: absolute; z-index: -1; left: -90px; bottom: -130px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(10,106,201,.55), transparent 70%); filter: blur(10px); }
    .af-hero__main { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .af-back { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background-color .2s, transform .2s; }
    .af-back:hover { background: rgba(255,255,255,.2); transform: translateX(-2px); }
    .af-hero__icon { width: 50px; height: 50px; flex-shrink: 0; border-radius: 15px; background: rgba(232,191,74,.16); border: 1px solid rgba(232,191,74,.25); color: #e8bf4a; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .af-hero__eyebrow { font-size: .68rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #e8bf4a; }
    .af-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.32rem; font-weight: 700; letter-spacing: -.01em; }
    .af-hero__sub { margin-top: .1rem; font-size: .83rem; color: rgba(255,255,255,.7); }
    .af-steps { display: flex; align-items: center; gap: .4rem; padding: .55rem .7rem; border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); font-size: .74rem; color: rgba(255,255,255,.75); }
    .af-steps i { width: 22px; height: 22px; border-radius: 50%; display: grid !important; place-items: center; font-size: 10px; background: rgba(255,255,255,.12); color: rgba(255,255,255,.6); transition: background-color .3s, color .3s; }
    .af-steps i.is-ok { background: #e8bf4a; color: #042c57; }
    .af-steps b { margin-left: .3rem; color: #fff; font-weight: 600; }
    @media (max-width: 640px) { .af-hero__icon { display: none; } }

    /* ===== Tata letak ===== */
    .af-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .af-layout { grid-template-columns: minmax(0, 1fr) 350px; gap: 1.5rem; } }
    .af-form { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .af-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: border-color .3s, box-shadow .3s; }
    .af-card:focus-within { border-color: #d6e4f5; box-shadow: 0 18px 40px -30px rgba(10,106,201,.45); }
    .af-card__head { display: flex; align-items: center; gap: .85rem; padding: 1.05rem 1.35rem; border-bottom: 1px solid #f1f5f9; }
    .af-card__ic { --c: #0A6AC9; --cs: #eef4fc; width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .af-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .96rem; font-weight: 600; color: #0f172a; }
    .af-card__head p { font-size: .75rem; color: #94a3b8; margin-top: .05rem; }
    .af-card__ok { margin-left: auto; flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; font-size: 11px; background: #f1f5f9; color: #cbd5e1; transition: background-color .3s, color .3s; }
    .af-card__ok.is-ok { background: #dcfce7; color: #16a34a; }
    .af-card__body { padding: 1.35rem; display: grid; gap: 1.15rem; }

    /* ===== Field ===== */
    .af-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .8rem; font-weight: 600; color: #334155; }
    .af-label small { font-weight: 500; color: #a0aec0; font-size: .72rem; }
    .af-label small.is-warn { color: #d97706; }
    .af-req { color: #dc2626; margin-left: .15rem; }
    .af-field { position: relative; display: flex; align-items: center; }
    .af-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .af-field--top > i { top: .9rem; }
    .af-field:focus-within > i { color: #0A6AC9; }
    .af-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.65rem; border: 1.5px solid #e8edf3; border-radius: 12px; background: #f8fafc; font-size: .87rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .af-input::placeholder { color: #a8b3c2; }
    .af-input:hover { border-color: #dbe3ee; }
    .af-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .af-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    .af-input--lg { min-height: 52px; font-size: .95rem; font-weight: 600; }
    textarea.af-input { resize: vertical; line-height: 1.65; }
    .af-hint { margin-top: .45rem; display: flex; align-items: flex-start; gap: .35rem; font-size: .73rem; color: #94a3b8; line-height: 1.5; }
    .af-hint i { margin-top: .15rem; font-size: 11px; }
    .af-err { display: flex; align-items: center; gap: .3rem; margin-top: .4rem; font-size: .75rem; color: #dc2626; }

    /* Tanggal cepat */
    .af-quick { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .6rem; }
    .af-quick button { display: inline-flex; align-items: center; gap: .35rem; padding: .38rem .75rem; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; font-size: .74rem; font-weight: 500; color: #475569; transition: border-color .2s, background-color .2s, color .2s; }
    .af-quick button:hover { border-color: #bcd4ef; color: #0A6AC9; }
    .af-quick button.is-on { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
    .af-rel { display: inline-flex; align-items: center; gap: .3rem; padding: .18rem .55rem; border-radius: 999px; font-size: .7rem; font-weight: 600; background: #eef4fc; color: #0A6AC9; }
    .af-rel.is-today { background: #dcfce7; color: #15803d; }
    .af-rel.is-past { background: #f1f5f9; color: #64748b; }

    /* Lokasi */
    .af-maps { position: absolute; right: .4rem; display: inline-flex; align-items: center; gap: .3rem; height: 36px; padding: 0 .75rem; border-radius: 9px; background: #eef4fc; color: #0A6AC9; font-size: .74rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .af-maps:hover { background: #0A6AC9; color: #fff; }
    .af-field--maps .af-input { padding-right: 8.6rem; }
    @media (max-width: 480px) { .af-maps span { display: none; } .af-field--maps .af-input { padding-right: 3.4rem; } }
    .af-note { display: flex; align-items: flex-start; gap: .55rem; padding: .75rem .9rem; border-radius: 12px; font-size: .76rem; line-height: 1.55; }
    .af-note i { margin-top: .15rem; font-size: 12px; flex-shrink: 0; }
    .af-note--ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    .af-note--warn { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }

    /* Publikasi */
    .af-pub { display: grid; gap: .75rem; }
    @media (min-width: 640px) { .af-pub { grid-template-columns: 1fr 1fr; } }
    .af-pub label { position: relative; cursor: pointer; }
    .af-pub input { position: absolute; opacity: 0; pointer-events: none; }
    .af-pub__box { display: flex; align-items: flex-start; gap: .8rem; height: 100%; padding: 1rem 1.05rem; border-radius: 14px; border: 1.5px solid #e8edf3; background: #fbfcfe; transition: border-color .2s, background-color .2s, box-shadow .2s; }
    .af-pub__box:hover { border-color: #d3dde9; }
    .af-pub__ic { width: 36px; height: 36px; flex-shrink: 0; border-radius: 11px; display: grid; place-items: center; font-size: 14px; background: #f1f5f9; color: #94a3b8; transition: background-color .2s, color .2s; }
    .af-pub__box b { display: block; font-size: .86rem; font-weight: 600; color: #0f172a; }
    .af-pub__box small { display: block; margin-top: .15rem; font-size: .74rem; color: #64748b; line-height: 1.5; }
    .af-pub__radio { margin-left: auto; width: 18px; height: 18px; flex-shrink: 0; border-radius: 50%; border: 2px solid #cbd5e1; transition: border-color .2s, box-shadow .2s; }
    .af-pub input:checked + .af-pub__box { border-color: var(--c); background: var(--cs); box-shadow: 0 10px 24px -18px var(--c); }
    .af-pub input:checked + .af-pub__box .af-pub__ic { background: var(--c); color: #fff; }
    .af-pub input:checked + .af-pub__box .af-pub__radio { border-color: var(--c); box-shadow: inset 0 0 0 3px #fff, inset 0 0 0 9px var(--c); }
    .af-pub input:focus-visible + .af-pub__box { outline: 2px solid #0A6AC9; outline-offset: 2px; }

    /* Bilah aksi */
    .af-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .7rem .75rem .7rem 1.15rem; border-radius: 1.1rem; background: rgba(255,255,255,.94); border: 1px solid #e8edf3; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); box-shadow: 0 20px 40px -24px rgba(15,23,42,.35); transition: border-color .3s, background-color .3s; }
    .af-bar.is-dirty { border-color: #f5d79a; background: rgba(255,251,240,.96); }
    .af-bar__msg { display: flex; align-items: center; gap: .5rem; font-size: .79rem; color: #64748b; }
    .af-bar__dot { width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; }
    .af-bar.is-dirty .af-bar__dot { background: #d97706; animation: afPulse 1.6s ease-in-out infinite; }
    .af-bar.is-dirty .af-bar__msg { color: #92400e; font-weight: 500; }
    @keyframes afPulse { 0% { box-shadow: 0 0 0 0 rgba(217,119,6,.45); } 100% { box-shadow: 0 0 0 7px rgba(217,119,6,0); } }
    .af-bar__act { display: flex; gap: .5rem; }
    .af-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 42px; padding: 0 1.25rem; border-radius: 12px; font-size: .84rem; font-weight: 600; transition: background-color .2s, filter .2s, color .2s, opacity .2s; }
    .af-btn--ghost { background: #f1f5f9; color: #475569; }
    .af-btn--ghost:hover { background: #e2e8f0; color: #0f172a; }
    .af-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .af-btn--primary:hover { filter: brightness(1.07); }
    .af-btn--primary:disabled { opacity: .7; cursor: wait; }
    @media (max-width: 640px) { .af-bar__msg { width: 100%; } .af-bar__act { width: 100%; } .af-bar__act .af-btn { flex: 1; } }

    /* ===== Pratinjau ===== */
    .af-preview { position: sticky; top: 5.5rem; display: flex; flex-direction: column; gap: .9rem; }
    @media (max-width: 1023px) { .af-preview { position: static; } }
    .af-preview__lbl { display: flex; align-items: center; justify-content: space-between; padding: 0 .25rem; font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; }
    .af-preview__lbl span { display: inline-flex; align-items: center; gap: .45rem; }
    .af-preview__lbl span::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #22c55e; animation: afLive 1.6s ease-out infinite; }
    @keyframes afLive { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
    .af-st { display: inline-flex; align-items: center; gap: .3rem; padding: .22rem .6rem; border-radius: 999px; font-size: .66rem; letter-spacing: .04em; }
    .af-st.is-on { background: #dcfce7; color: #15803d; }
    .af-st.is-off { background: #f1f5f9; color: #64748b; }

    .af-pv { position: relative; overflow: hidden; background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 24px 48px -32px rgba(4,44,87,.55); transition: opacity .3s, filter .3s; }
    .af-pv.is-off { opacity: .6; filter: grayscale(.35); }
    .af-pv__top { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.15rem; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; }
    .af-pv__top::before { content: ''; position: absolute; z-index: -1; right: -30px; top: -30px; width: 130px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .12; }
    .af-pv__date { width: 62px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; padding: .5rem .2rem; border-radius: 13px; line-height: 1; background: #fff; color: #042c57; border-bottom: 3px solid #d4a73a; box-shadow: 0 10px 20px -12px rgba(0,0,0,.5); }
    .af-pv__date small { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #c99a3e; }
    .af-pv__date strong { margin: .25rem 0; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.55rem; font-weight: 800; }
    .af-pv__date span { font-size: .58rem; font-weight: 700; text-transform: uppercase; color: #64748b; }
    .af-pv__when { min-width: 0; }
    .af-pv__when small { display: block; font-size: .66rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #e8bf4a; }
    .af-pv__when p { margin-top: .2rem; font-size: .8rem; font-weight: 500; color: rgba(255,255,255,.9); }
    .af-pv__body { padding: 1.05rem 1.15rem 1.15rem; }
    .af-pv__title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 700; line-height: 1.4; color: #0f172a; word-break: break-word; }
    .af-pv__title.is-ph, .af-pv__desc.is-ph { color: #cbd5e1; }
    .af-pv__desc { margin-top: .35rem; font-size: .8rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; }
    .af-pv__meta { display: flex; align-items: flex-start; gap: .45rem; margin-top: .85rem; padding-top: .85rem; border-top: 1px dashed #e8edf3; font-size: .76rem; color: #475569; }
    .af-pv__meta i { color: #0A6AC9; font-size: 12px; margin-top: .15rem; }
    .af-pv__btns { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; margin-top: .9rem; }
    .af-pv__btns span { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; height: 34px; border-radius: 10px; font-size: .72rem; font-weight: 600; background: #f1f5f9; color: #475569; }
    .af-pv__btns span:first-child { background: #eef4fc; color: #0A6AC9; }

    .af-check { background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; padding: .95rem 1rem; }
    .af-check h4 { font-size: .78rem; font-weight: 700; color: #0f172a; margin-bottom: .6rem; }
    .af-check li { display: flex; align-items: center; gap: .55rem; padding: .3rem 0; font-size: .78rem; color: #94a3b8; transition: color .25s; }
    .af-check li i { width: 20px; height: 20px; border-radius: 50%; display: grid !important; place-items: center; font-size: 9px; background: #f1f5f9; color: #cbd5e1; transition: background-color .25s, color .25s; }
    .af-check li.is-ok { color: #334155; }
    .af-check li.is-ok i { background: #dcfce7; color: #16a34a; }
</style>
@endpush

@section('content')
<div class="af" x-data="{
    title: @js($judulAwal),
    date: @js($tanggalAwal),
    location: @js($lokasiAwal),
    description: @js($deskAwal),
    pub: @js($publikAwal ? '1' : '0'),
    lokasiTersimpan: @js($lokasiTersimpan),
    adaKoordinat: @js((bool) $adaKoordinat),
    awal: '',
    saving: false,
    init() {
        this.awal = this.snap();
        window.addEventListener('beforeunload', (e) => { if (this.dirty && !this.saving) { e.preventDefault(); e.returnValue = ''; } });
    },
    snap() { return JSON.stringify([this.title, this.date, this.location, this.description, this.pub]); },
    get dirty() { return this.snap() !== this.awal; },
    batal() { [this.title, this.date, this.location, this.description, this.pub] = JSON.parse(this.awal); },
    get tgl() { return this.date ? new Date(this.date + 'T00:00:00') : null; },
    fmt(opts) { return this.tgl ? this.tgl.toLocaleDateString('id-ID', opts) : '–'; },
    iso(d) { const z = n => String(n).padStart(2, '0'); return d.getFullYear() + '-' + z(d.getMonth() + 1) + '-' + z(d.getDate()); },
    geser(hari) { const d = new Date(); d.setDate(d.getDate() + hari); return this.iso(d); },
    get selisih() { if (!this.tgl) return null; const t = new Date(); t.setHours(0,0,0,0); return Math.round((this.tgl - t) / 86400000); },
    get relatif() {
        const s = this.selisih;
        if (s === null) return '';
        if (s === 0) return 'Hari ini';
        if (s === 1) return 'Besok';
        if (s === -1) return 'Kemarin';
        return s > 0 ? s + ' hari lagi' : Math.abs(s) + ' hari lalu';
    },
    get lokasiBerubah() { return this.adaKoordinat && this.location.trim() !== this.lokasiTersimpan.trim(); },
    get mapsUrl() { return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(this.location); },
    get okInfo() { return this.title.trim() !== '' && this.date !== ''; },
    get okLokasi() { return this.location.trim() !== ''; },
    get siap() { return [this.title.trim() !== '', this.date !== '', this.okLokasi].filter(Boolean).length; }
}">

    {{-- Hero --}}
    <section class="af-hero">
        <div class="af-hero__main">
            <a href="{{ route('admin.agenda.index') }}" class="af-back" aria-label="Kembali"><i class="fi fi-rs-arrow-small-left"></i></a>
            <span class="af-hero__icon"><i class="fi fi-rs-calendar-clock"></i></span>
            <div>
                <p class="af-hero__eyebrow">Agenda Kegiatan</p>
                <h1>{{ $edit ? 'Edit Agenda' : 'Tambah Agenda Baru' }}</h1>
                <p class="af-hero__sub">{{ $edit ? 'Perbarui informasi agenda kegiatan.' : 'Buat jadwal kegiatan baru untuk ditampilkan di website.' }}</p>
            </div>
        </div>
        <div class="af-steps">
            <i class="fi fi-rs-check" :class="title.trim() && 'is-ok'" title="Judul"></i>
            <i class="fi fi-rs-check" :class="date && 'is-ok'" title="Tanggal"></i>
            <i class="fi fi-rs-check" :class="okLokasi && 'is-ok'" title="Lokasi"></i>
            <b x-text="siap + '/3 wajib terisi'"></b>
        </div>
    </section>

    <div class="af-layout">
        <form action="{{ $edit ? route('admin.agenda.update', $agendum) : route('admin.agenda.store') }}" method="POST" class="af-form" @submit="saving = true">
            @csrf
            @if($edit) @method('PUT') @endif

            {{-- 1. Informasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__ic"><i class="fi fi-rs-document"></i></span>
                    <div><h3>Informasi Agenda</h3><p>Nama kegiatan, tanggal, dan penjelasannya</p></div>
                    <span class="af-card__ok" :class="okInfo && 'is-ok'"><i class="fi fi-rs-check"></i></span>
                </div>
                <div class="af-card__body">
                    <div>
                        <label for="title" class="af-label"><span>Judul Kegiatan<span class="af-req">*</span></span><small :class="title.length > 230 && 'is-warn'" x-text="title.length + '/255'"></small></label>
                        <div class="af-field">
                            <i class="fi fi-rs-edit"></i>
                            <input type="text" id="title" name="title" maxlength="255" x-model="title" value="{{ $judulAwal }}" class="af-input af-input--lg @error('title') is-invalid @enderror" placeholder="Contoh: Rapat Umum Pemegang Saham 2026" autocomplete="off">
                        </div>
                        @error('title')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="date" class="af-label">
                            <span>Tanggal Pelaksanaan<span class="af-req">*</span></span>
                            <span x-show="date" x-cloak class="af-rel" :class="selisih === 0 ? 'is-today' : (selisih < 0 ? 'is-past' : '')"><i class="fi fi-rs-clock"></i> <span x-text="relatif"></span></span>
                        </label>
                        <div class="af-field">
                            <i class="fi fi-rs-calendar"></i>
                            <input type="date" id="date" name="date" x-model="date" value="{{ $tanggalAwal }}" class="af-input @error('date') is-invalid @enderror">
                        </div>
                        <div class="af-quick">
                            <button type="button" @click="date = geser(0)" :class="date === geser(0) && 'is-on'"><i class="fi fi-rs-calendar-day"></i> Hari ini</button>
                            <button type="button" @click="date = geser(1)" :class="date === geser(1) && 'is-on'">Besok</button>
                            <button type="button" @click="date = geser(7)" :class="date === geser(7) && 'is-on'">Minggu depan</button>
                            <button type="button" @click="date = geser(30)" :class="date === geser(30) && 'is-on'">Bulan depan</button>
                        </div>
                        <p x-show="selisih !== null && selisih < 0" x-cloak class="af-hint" style="color:#b45309"><i class="fi fi-rs-info"></i> Tanggal ini sudah lewat, agenda akan tampil sebagai kegiatan yang telah berlangsung.</p>
                        @error('date')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="af-label"><span>Deskripsi</span><small :class="description.length > 1900 && 'is-warn'"><span x-text="description.length"></span>/2000 · opsional</small></label>
                        <div class="af-field af-field--top">
                            <i class="fi fi-rs-align-left"></i>
                            <textarea id="description" name="description" rows="4" maxlength="2000" x-model="description" class="af-input @error('description') is-invalid @enderror" placeholder="Jelaskan singkat tentang kegiatan ini, misalnya agenda acara, peserta, atau dress code.">{{ $deskAwal }}</textarea>
                        </div>
                        @error('description')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- 2. Lokasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__ic" style="--c:#16a34a; --cs:#ecfdf5"><i class="fi fi-rs-marker"></i></span>
                    <div><h3>Lokasi Kegiatan</h3><p>Nama tempat atau alamat pelaksanaan</p></div>
                    <span class="af-card__ok" :class="okLokasi && 'is-ok'"><i class="fi fi-rs-check"></i></span>
                </div>
                <div class="af-card__body">
                    <div>
                        <label for="location" class="af-label"><span>Nama Lokasi<span class="af-req">*</span></span><small x-text="location.length + '/255'"></small></label>
                        <div class="af-field af-field--maps">
                            <i class="fi fi-rs-marker"></i>
                            <input type="text" id="location" name="location" maxlength="255" x-model="location" value="{{ $lokasiAwal }}" class="af-input @error('location') is-invalid @enderror" placeholder="Contoh: Aceh Convention Center, Banda Aceh" autocomplete="off">
                            <a x-show="location.trim().length > 2" x-cloak :href="mapsUrl" target="_blank" rel="noopener" class="af-maps" title="Cek di Google Maps"><i class="fi fi-rs-map"></i> <span>Cek di Maps</span></a>
                        </div>
                        <p class="af-hint"><i class="fi fi-rs-info"></i> Tulis nama tempat beserta kotanya. Tombol "Lihat Peta" di website akan mencari lokasi ini di Google Maps.</p>
                        @error('location')<p class="af-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    @if($adaKoordinat)
                        <div x-show="!lokasiBerubah" class="af-note af-note--ok">
                            <i class="fi fi-rs-check-circle"></i>
                            <span>Agenda ini sudah punya titik peta yang tersimpan sebelumnya, dan titik itu tetap dipakai selama nama lokasi tidak diubah.</span>
                        </div>
                        <div x-show="lokasiBerubah" x-cloak class="af-note af-note--warn">
                            <i class="fi fi-rs-info"></i>
                            <span>Nama lokasi diubah, jadi titik peta lama akan dihapus saat disimpan. Tombol "Lihat Peta" kemudian mencari lokasi berdasarkan nama yang baru.</span>
                        </div>
                        <template x-if="lokasiBerubah">
                            <div>
                                <input type="hidden" name="latitude" value="">
                                <input type="hidden" name="longitude" value="">
                            </div>
                        </template>
                    @endif
                </div>
            </section>

            {{-- 3. Publikasi --}}
            <section class="af-card">
                <div class="af-card__head">
                    <span class="af-card__ic" style="--c:#c99a3e; --cs:#fdf6e7"><i class="fi fi-rs-eye"></i></span>
                    <div><h3>Publikasi</h3><p>Atur apakah agenda langsung tampil di website</p></div>
                    <span class="af-card__ok is-ok"><i class="fi fi-rs-check"></i></span>
                </div>
                <div class="af-card__body">
                    <div class="af-pub">
                        <label style="--c:#16a34a; --cs:#f0fdf4">
                            <input type="radio" name="is_published" value="1" x-model="pub" @checked($publikAwal)>
                            <span class="af-pub__box">
                                <span class="af-pub__ic"><i class="fi fi-rs-globe"></i></span>
                                <span><b>Publikasikan</b><small>Agenda langsung terlihat oleh pengunjung website.</small></span>
                                <span class="af-pub__radio"></span>
                            </span>
                        </label>
                        <label style="--c:#64748b; --cs:#f8fafc">
                            <input type="radio" name="is_published" value="0" x-model="pub" @checked(!$publikAwal)>
                            <span class="af-pub__box">
                                <span class="af-pub__ic"><i class="fi fi-rs-ban"></i></span>
                                <span><b>Simpan sebagai draft</b><small>Tersimpan tapi belum tampil, bisa dipublikasikan nanti.</small></span>
                                <span class="af-pub__radio"></span>
                            </span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- Bilah aksi --}}
            <div class="af-bar" :class="dirty && 'is-dirty'">
                <p class="af-bar__msg">
                    <span class="af-bar__dot"></span>
                    <span x-text="dirty ? 'Ada perubahan yang belum disimpan' : '{{ $edit ? 'Belum ada perubahan' : 'Isi formulir untuk membuat agenda' }}'"></span>
                </p>
                <div class="af-bar__act">
                    @if($edit)
                        <button type="button" class="af-btn af-btn--ghost" x-show="dirty" x-cloak @click="batal()"><i class="fi fi-rs-undo"></i> Batalkan</button>
                    @endif
                    <a href="{{ route('admin.agenda.index') }}" class="af-btn af-btn--ghost" x-show="!dirty || {{ $edit ? 'false' : 'true' }}">Kembali</a>
                    <button type="submit" class="af-btn af-btn--primary" :disabled="saving">
                        <i class="fi fi-rs-disk"></i>
                        <span x-text="saving ? 'Menyimpan...' : '{{ $edit ? 'Simpan Perubahan' : 'Simpan Agenda' }}'"></span>
                    </button>
                </div>
            </div>
        </form>

        {{-- Pratinjau --}}
        <aside class="af-preview">
            <p class="af-preview__lbl">
                <span>Pratinjau di Website</span>
                <em class="af-st" :class="pub === '1' ? 'is-on' : 'is-off'" style="font-style:normal" x-text="pub === '1' ? 'Publik' : 'Draft'"></em>
            </p>

            <div class="af-pv" :class="pub !== '1' && 'is-off'">
                <div class="af-pv__top">
                    <div class="af-pv__date">
                        <small x-text="fmt({ weekday: 'short' })"></small>
                        <strong x-text="tgl ? String(tgl.getDate()).padStart(2, '0') : '--'"></strong>
                        <span x-text="fmt({ month: 'short', year: 'numeric' })"></span>
                    </div>
                    <div class="af-pv__when">
                        <small x-text="relatif || 'Agenda'"></small>
                        <p x-text="date ? fmt({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) : 'Tanggal belum dipilih'"></p>
                    </div>
                </div>
                <div class="af-pv__body">
                    <p class="af-pv__title" :class="!title.trim() && 'is-ph'" x-text="title || 'Judul kegiatan'"></p>
                    <p class="af-pv__desc" :class="!description.trim() && 'is-ph'" x-text="description || 'Deskripsi singkat kegiatan akan tampil di sini.'"></p>
                    <div class="af-pv__meta">
                        <i class="fi fi-rs-marker"></i>
                        <span x-text="location || 'Lokasi belum diisi'"></span>
                    </div>
                    <div class="af-pv__btns">
                        <span><i class="fi fi-rs-map"></i> Lihat Peta</span>
                        <span><i class="fi fi-rs-calendar"></i> Kalender</span>
                    </div>
                </div>
            </div>

            <div class="af-check">
                <h4>Kelengkapan</h4>
                <ul>
                    <li :class="title.trim() && 'is-ok'"><i class="fi fi-rs-check"></i> Judul kegiatan</li>
                    <li :class="date && 'is-ok'"><i class="fi fi-rs-check"></i> Tanggal pelaksanaan</li>
                    <li :class="okLokasi && 'is-ok'"><i class="fi fi-rs-check"></i> Lokasi kegiatan</li>
                    <li :class="description.trim() && 'is-ok'"><i class="fi fi-rs-check"></i> Deskripsi <small style="color:#cbd5e1">(opsional)</small></li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
