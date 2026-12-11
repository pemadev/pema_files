@extends('admin.layouts.master')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')

@php
    $keys = ['alamat', 'email', 'telepon', 'fax', 'karir_link', 'produk_link', 'instagram', 'facebook', 'twitter', 'youtube'];
    $nilaiAwal = [];
    foreach ($keys as $k) {
        $v = old($k, $settings[$k] ?? '');
        $nilaiAwal[$k] = $v === '#' ? '' : (string) $v;
    }

    $sosmed = [
        ['instagram', 'Instagram', 'fi-brands-instagram', 'https://instagram.com/pema', '#e1306c'],
        ['facebook', 'Facebook', 'fi-brands-facebook', 'https://facebook.com/pema', '#1877f2'],
        ['twitter', 'Twitter / X', 'fi-brands-twitter-alt', 'https://x.com/pema', '#0f172a'],
        ['youtube', 'YouTube', 'fi-brands-youtube', 'https://youtube.com/@pema', '#ff0000'],
    ];

    $bagian = [
        ['kontak', 'Informasi Kontak', 'fi-rs-info', ['alamat', 'email', 'telepon', 'fax']],
        ['tautan', 'Tautan Website', 'fi-rs-link', ['karir_link', 'produk_link']],
        ['sosmed', 'Sosial Media', 'fi-rs-share', ['instagram', 'facebook', 'twitter', 'youtube']],
    ];
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css">
<style>
    .st i.fi { display: inline-flex; line-height: 1; }
    [x-cloak] { display: none !important; }
 
    /* ===== Hero ===== */
    .st-hero { position: relative; overflow: hidden; isolation: isolate; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; padding: 1.6rem 1.8rem; border-radius: 1.5rem; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); color: #fff; box-shadow: 0 24px 48px -30px rgba(4,44,87,.8); }
    .st-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .09; }
    .st-hero::after { content: ''; position: absolute; z-index: -1; left: -80px; bottom: -120px; width: 280px; height: 280px; border-radius: 50%; background: radial-gradient(circle, rgba(10,106,201,.55), transparent 70%); filter: blur(10px); }
    .st-hero__main { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .st-hero__icon { width: 52px; height: 52px; border-radius: 16px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16); display: flex; align-items: center; justify-content: center; font-size: 21px; color: #e8bf4a; flex-shrink: 0; }
    .st-hero h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 700; letter-spacing: -.01em; }
    .st-hero p { font-size: .84rem; color: rgba(255,255,255,.7); margin-top: .2rem; max-width: 520px; }
    .st-ring { display: flex; align-items: center; gap: .85rem; padding: .7rem 1rem .7rem .75rem; border-radius: 1.1rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); }
    .st-ring__c { --p: 0; width: 54px; height: 54px; border-radius: 50%; display: grid; place-items: center; background: conic-gradient(#e8bf4a calc(var(--p) * 1%), rgba(255,255,255,.14) 0); transition: --p .6s; }
    .st-ring__c span { width: 42px; height: 42px; border-radius: 50%; background: #042c57; display: grid; place-items: center; font-size: .78rem; font-weight: 700; }
    .st-ring b { display: block; font-size: .9rem; }
    .st-ring small { font-size: .74rem; color: rgba(255,255,255,.65); }

    /* ===== Tata letak ===== */
    .st-layout { display: grid; gap: 1.25rem; margin-top: 1.25rem; }
    @media (min-width: 1024px) { .st-layout { grid-template-columns: 250px minmax(0, 1fr); gap: 1.5rem; align-items: start; } }
    .st-side { display: none; }
    @media (min-width: 1024px) { .st-side { display: flex; flex-direction: column; gap: 1rem; position: sticky; top: 5.5rem; } }

    .st-nav { background: #fff; border: 1px solid #eef0f3; border-radius: 1.2rem; padding: .5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .st-nav a { display: flex; align-items: center; gap: .7rem; padding: .6rem .65rem; border-radius: 12px; font-size: .84rem; font-weight: 500; color: #475569; transition: background-color .2s, color .2s; }
    .st-nav a > span:first-child { width: 32px; height: 32px; border-radius: 10px; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; transition: background-color .2s, color .2s; }
    .st-nav a:hover { background: #f8fafc; color: #0f172a; }
    .st-nav a.is-active { background: #eef4fc; color: #0A6AC9; font-weight: 600; }
    .st-nav a.is-active > span:first-child { background: #0A6AC9; color: #fff; }
    .st-nav__count { margin-left: auto; font-size: .7rem; font-weight: 600; padding: .15rem .5rem; border-radius: 999px; background: #f1f5f9; color: #94a3b8; }
    .st-nav__count.is-full { background: #ecfdf5; color: #16a34a; }

    /* Pratinjau footer */
    .st-prev { position: relative; overflow: hidden; isolation: isolate; border-radius: 1.2rem; padding: 1.1rem; background: linear-gradient(160deg, #053468, #031f40); color: #fff; }
    .st-prev::before { content: ''; position: absolute; z-index: -1; right: -40px; bottom: -40px; width: 150px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
    .st-prev__tag { display: inline-flex; align-items: center; gap: .35rem; font-size: .66rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #e8bf4a; }
    .st-prev ul { margin-top: .8rem; display: grid; gap: .6rem; }
    .st-prev li { display: flex; gap: .55rem; font-size: .74rem; line-height: 1.5; color: rgba(255,255,255,.85); word-break: break-word; }
    .st-prev li i { color: #e8bf4a; margin-top: .2rem; font-size: 11px; flex-shrink: 0; }
    .st-prev li.is-empty { color: rgba(255,255,255,.35); font-style: italic; }
    .st-prev__soc { display: flex; gap: .4rem; margin-top: .9rem; padding-top: .85rem; border-top: 1px solid rgba(255,255,255,.1); }
    .st-prev__soc span { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; font-size: 12px; background: rgba(255,255,255,.1); transition: opacity .25s, background-color .25s; }
    .st-prev__soc span.is-off { opacity: .3; }

    /* ===== Kartu ===== */
    .st-cards { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .st-card { background: #fff; border: 1px solid #eef0f3; border-radius: 1.3rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); scroll-margin-top: 5.5rem; transition: border-color .3s, box-shadow .3s; }
    .st-card:focus-within { border-color: #d6e4f5; box-shadow: 0 18px 40px -30px rgba(10,106,201,.45); }
    .st-card__head { display: flex; align-items: center; gap: .85rem; padding: 1.1rem 1.35rem; border-bottom: 1px solid #f1f5f9; }
    .st-card__icon { --c: #0A6AC9; --cs: #eef4fc; width: 42px; height: 42px; border-radius: 13px; background: var(--cs); color: var(--c); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .st-card__head h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .98rem; font-weight: 600; color: #0f172a; }
    .st-card__head p { font-size: .76rem; color: #94a3b8; margin-top: .1rem; }
    .st-card__badge { margin-left: auto; flex-shrink: 0; display: inline-flex; align-items: center; gap: .3rem; font-size: .72rem; font-weight: 600; padding: .3rem .65rem; border-radius: 999px; background: #f1f5f9; color: #64748b; }
    .st-card__badge.is-full { background: #ecfdf5; color: #16a34a; }
    .st-card__body { padding: 1.35rem; display: grid; gap: 1.1rem; }
    .st-grid2 { display: grid; gap: 1.1rem; }
    @media (min-width: 640px) { .st-grid2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    /* ===== Field ===== */
    .st-label { display: flex; align-items: center; gap: .4rem; margin-bottom: .45rem; font-size: .8rem; font-weight: 600; color: #334155; }
    .st-label small { margin-left: auto; font-weight: 500; color: #a0aec0; font-size: .72rem; }
    .st-field { position: relative; display: flex; align-items: center; }
    .st-field > i { position: absolute; left: .95rem; color: #94a3b8; font-size: 14px; pointer-events: none; transition: color .2s; }
    .st-field--top > i { top: .9rem; }
    .st-input { width: 100%; min-height: 46px; padding: .7rem 1rem .7rem 2.6rem; border: 1.5px solid #e8edf3; border-radius: 12px; background: #f8fafc; font-size: .87rem; color: #0f172a; outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; }
    .st-input::placeholder { color: #a8b3c2; }
    .st-input:hover { border-color: #dbe3ee; }
    .st-input:focus { border-color: #0A6AC9; background: #fff; box-shadow: 0 0 0 4px rgba(10,106,201,.1); }
    .st-field:focus-within > i { color: #0A6AC9; }
    .st-input.is-invalid { border-color: #fca5a5; background: #fffafa; }
    textarea.st-input { resize: vertical; line-height: 1.6; }
    .st-hint { margin-top: .4rem; font-size: .73rem; color: #94a3b8; }
    .st-err { margin-top: .4rem; display: flex; align-items: center; gap: .3rem; font-size: .75rem; color: #dc2626; }
    .st-open { position: absolute; right: .4rem; display: inline-flex; align-items: center; gap: .3rem; height: 34px; padding: 0 .7rem; border-radius: 9px; background: #eef4fc; color: #0A6AC9; font-size: .74rem; font-weight: 600; transition: background-color .2s, color .2s; }
    .st-open:hover { background: #0A6AC9; color: #fff; }
    .st-field--open .st-input { padding-right: 5rem; }

    /* Tautan */
    .st-link { display: flex; gap: 1rem; padding: 1rem; border-radius: 1rem; border: 1px solid #eef0f3; background: linear-gradient(180deg, #fff, #fbfcfe); }
    .st-link__ic { --c: #0A6AC9; --cs: #eef4fc; width: 40px; height: 40px; border-radius: 12px; background: var(--cs); color: var(--c); display: grid; place-items: center; font-size: 15px; flex-shrink: 0; }
    .st-link > div:last-child { flex: 1; min-width: 0; }

    /* Sosial media */
    .st-soc { --b: #0A6AC9; position: relative; padding: 1rem; border-radius: 1rem; border: 1px solid #eef0f3; background: #fff; transition: border-color .25s, box-shadow .25s; }
    .st-soc:focus-within { border-color: color-mix(in srgb, var(--b) 35%, #fff); box-shadow: 0 14px 30px -22px color-mix(in srgb, var(--b) 70%, transparent); }
    .st-soc__top { display: flex; align-items: center; gap: .7rem; margin-bottom: .75rem; }
    .st-soc__ic { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; color: #fff; background: var(--b); box-shadow: 0 8px 18px -10px var(--b); }
    .st-soc__top b { font-size: .86rem; color: #0f172a; font-weight: 600; }
    .st-soc__st { margin-left: auto; display: inline-flex; align-items: center; gap: .35rem; font-size: .7rem; font-weight: 600; color: #a0aec0; }
    .st-soc__st::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .st-soc__st.is-on { color: #16a34a; }
    .st-soc .st-input { padding-left: 1rem; }

    /* ===== Bilah simpan ===== */
    .st-save { position: sticky; bottom: 1rem; z-index: 20; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .75rem .8rem .75rem 1.2rem; border-radius: 1.1rem; background: rgba(255,255,255,.94); border: 1px solid #e8edf3; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); box-shadow: 0 20px 40px -24px rgba(15,23,42,.35); transition: border-color .3s, background-color .3s; }
    .st-save.is-dirty { border-color: #f5d79a; background: rgba(255,251,240,.96); }
    .st-save__msg { display: flex; align-items: center; gap: .5rem; font-size: .8rem; color: #64748b; }
    .st-save__dot { width: 8px; height: 8px; border-radius: 50%; background: #16a34a; box-shadow: 0 0 0 4px rgba(22,163,74,.15); }
    .st-save.is-dirty .st-save__dot { background: #d97706; box-shadow: 0 0 0 4px rgba(217,119,6,.18); animation: stPulse 1.6s ease-in-out infinite; }
    .st-save.is-dirty .st-save__msg { color: #92400e; font-weight: 500; }
    @keyframes stPulse { 50% { box-shadow: 0 0 0 7px rgba(217,119,6,0); } }
    .st-save__act { display: flex; gap: .5rem; }
    .st-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; height: 42px; padding: 0 1.2rem; border-radius: 12px; font-size: .84rem; font-weight: 600; transition: filter .2s, box-shadow .2s, background-color .2s, opacity .2s; }
    .st-btn--ghost { color: #64748b; background: #f1f5f9; }
    .st-btn--ghost:hover { background: #e2e8f0; color: #0f172a; }
    .st-btn--primary { background: linear-gradient(135deg, #0A6AC9, #0857a6); color: #fff; box-shadow: 0 12px 24px -12px rgba(10,106,201,.75); }
    .st-btn--primary:hover { filter: brightness(1.07); }
    .st-btn--primary:disabled { opacity: .7; cursor: wait; }
    @media (max-width: 640px) { .st-save__msg { width: 100%; } .st-save__act { width: 100%; } .st-save__act .st-btn { flex: 1; } }
</style>
@endpush

@section('content')
<div class="st" x-data="{
    f: @js($nilaiAwal),
    awal: '',
    section: 'kontak',
    saving: false,
    groups: @js(collect($bagian)->mapWithKeys(fn ($b) => [$b[0] => $b[3]])),
    init() {
        this.awal = JSON.stringify(this.f);
        const io = new IntersectionObserver((entries) => {
            entries.forEach(en => { if (en.isIntersecting) this.section = en.target.id; });
        }, { rootMargin: '-30% 0px -60% 0px' });
        document.querySelectorAll('.st-card[id]').forEach(el => io.observe(el));
        window.addEventListener('beforeunload', (e) => { if (this.dirty && !this.saving) { e.preventDefault(); e.returnValue = ''; } });
    },
    get dirty() { return JSON.stringify(this.f) !== this.awal; },
    isi(k) { return (this.f[k] || '').trim() !== ''; },
    hitung(g) { return this.groups[g].filter(k => this.isi(k)).length; },
    get total() { return Object.keys(this.f).filter(k => this.isi(k)).length; },
    get persen() { return Math.round(this.total / Object.keys(this.f).length * 100); },
    url(k) { return /^https?:\/\/\S+\.\S+/.test(this.f[k] || ''); },
    batal() { this.f = JSON.parse(this.awal); }
}">

    {{-- Hero --}}
    <section class="st-hero">
        <div class="st-hero__main">
            <span class="st-hero__icon"><i class="fi fi-rs-settings"></i></span>
            <div>
                <h1>Pengaturan Website</h1>
                <p>Kelola informasi kontak, tautan, dan sosial media yang tampil di halaman Kontak, navbar, dan footer website.</p>
            </div>
        </div>
        <div class="st-ring">
            <div class="st-ring__c" :style="`--p:${persen}`"><span x-text="persen + '%'"></span></div>
            <div>
                <b>Kelengkapan data</b>
                <small><span x-text="total"></span> dari {{ count($keys) }} isian terisi</small>
            </div>
        </div>
    </section>

    <div class="st-layout">
        {{-- Samping --}}
        <aside class="st-side">
            <nav class="st-nav">
                @foreach($bagian as [$id, $judul, $ikon, $isian])
                    <a href="#{{ $id }}" :class="section === '{{ $id }}' && 'is-active'">
                        <span><i class="fi {{ $ikon }}"></i></span>
                        {{ $judul }}
                        <span class="st-nav__count" :class="hitung('{{ $id }}') === {{ count($isian) }} && 'is-full'" x-text="hitung('{{ $id }}') + '/{{ count($isian) }}'"></span>
                    </a>
                @endforeach
            </nav>

            <div class="st-prev">
                <span class="st-prev__tag"><i class="fi fi-rs-eye"></i> Pratinjau footer</span>
                <ul>
                    <li :class="!isi('alamat') && 'is-empty'"><i class="fi fi-rs-marker"></i><span x-text="f.alamat || 'Alamat belum diisi'"></span></li>
                    <li :class="!isi('telepon') && 'is-empty'"><i class="fi fi-rs-phone-call"></i><span x-text="f.telepon || 'Telepon belum diisi'"></span></li>
                    <li :class="!isi('email') && 'is-empty'"><i class="fi fi-rs-envelope"></i><span x-text="f.email || 'Email belum diisi'"></span></li>
                </ul>
                <div class="st-prev__soc">
                    @foreach($sosmed as [$key, $label, $ikon])
                        <span :class="!isi('{{ $key }}') && 'is-off'" title="{{ $label }}"><i class="fi {{ $ikon }}"></i></span>
                    @endforeach
                </div>
            </div>
        </aside>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="st-cards" @submit="saving = true">
            @csrf

            {{-- Informasi Kontak --}}
            <section id="kontak" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon"><i class="fi fi-rs-info"></i></span>
                    <div><h3>Informasi Kontak</h3><p>Ditampilkan di halaman Kontak dan footer website</p></div>
                    <span class="st-card__badge" :class="hitung('kontak') === 4 && 'is-full'"><i class="fi fi-rs-check"></i> <span x-text="hitung('kontak') + '/4'"></span></span>
                </div>
                <div class="st-card__body">
                    <div>
                        <label for="alamat" class="st-label">Alamat <small x-text="(f.alamat || '').length + '/1000'"></small></label>
                        <div class="st-field st-field--top">
                            <i class="fi fi-rs-building"></i>
                            <textarea id="alamat" name="alamat" rows="3" maxlength="1000" x-model="f.alamat" class="st-input @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap perusahaan">{{ $nilaiAwal['alamat'] }}</textarea>
                        </div>
                        @error('alamat')<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="st-label">Email</label>
                        <div class="st-field">
                            <i class="fi fi-rs-envelope"></i>
                            <input type="email" id="email" name="email" x-model="f.email" value="{{ $nilaiAwal['email'] }}" class="st-input @error('email') is-invalid @enderror" placeholder="info@pema.co.id">
                        </div>
                        @error('email')<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                    </div>

                    <div class="st-grid2">
                        <div>
                            <label for="telepon" class="st-label">Telepon</label>
                            <div class="st-field">
                                <i class="fi fi-rs-phone-call"></i>
                                <input type="text" id="telepon" name="telepon" x-model="f.telepon" value="{{ $nilaiAwal['telepon'] }}" class="st-input @error('telepon') is-invalid @enderror" placeholder="(0651) 12345678">
                            </div>
                            @error('telepon')<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="fax" class="st-label">Fax</label>
                            <div class="st-field">
                                <i class="fi fi-rs-fax"></i>
                                <input type="text" id="fax" name="fax" x-model="f.fax" value="{{ $nilaiAwal['fax'] }}" class="st-input @error('fax') is-invalid @enderror" placeholder="(0651) 12345679">
                            </div>
                            @error('fax')<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- Tautan --}}
            <section id="tautan" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon" style="--c:#c99a3e; --cs:#fdf6e7"><i class="fi fi-rs-link"></i></span>
                    <div><h3>Tautan Website</h3><p>Link pendaftaran karir dan halaman produk</p></div>
                    <span class="st-card__badge" :class="hitung('tautan') === 2 && 'is-full'"><i class="fi fi-rs-check"></i> <span x-text="hitung('tautan') + '/2'"></span></span>
                </div>
                <div class="st-card__body">
                    @foreach([
                        ['karir_link', 'Link Pendaftaran Karir', 'Dipakai tombol "Isi Formulir Pendaftaran" di halaman Karir.', 'fi-rs-briefcase', '#c99a3e', '#fdf6e7', 'https://docs.google.com/forms/d/...'],
                        ['produk_link', 'Link Produk (Navbar)', 'Menu Produk di navbar, dibuka di tab baru.', 'fi-rs-shopping-cart', '#0A6AC9', '#eef4fc', 'https://example.com'],
                    ] as [$key, $judul, $ket, $ikon, $c, $cs, $contoh])
                        <div class="st-link">
                            <span class="st-link__ic" style="--c:{{ $c }}; --cs:{{ $cs }}"><i class="fi {{ $ikon }}"></i></span>
                            <div>
                                <label for="{{ $key }}" class="st-label">{{ $judul }}</label>
                                <div class="st-field st-field--open">
                                    <i class="fi fi-rs-globe"></i>
                                    <input type="url" id="{{ $key }}" name="{{ $key }}" x-model="f.{{ $key }}" value="{{ $nilaiAwal[$key] }}" class="st-input @error($key) is-invalid @enderror" placeholder="{{ $contoh }}">
                                    <a x-show="url('{{ $key }}')" x-cloak :href="f.{{ $key }}" target="_blank" rel="noopener" class="st-open"><i class="fi fi-rs-arrow-up-right"></i> Buka</a>
                                </div>
                                <p class="st-hint">{{ $ket }}</p>
                                @error($key)<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Sosial media --}}
            <section id="sosmed" class="st-card">
                <div class="st-card__head">
                    <span class="st-card__icon" style="--c:#7c3aed; --cs:#f5f3ff"><i class="fi fi-rs-share"></i></span>
                    <div><h3>Sosial Media</h3><p>Ikon sosial media di footer website</p></div>
                    <span class="st-card__badge" :class="hitung('sosmed') === 4 && 'is-full'"><i class="fi fi-rs-check"></i> <span x-text="hitung('sosmed') + '/4'"></span></span>
                </div>
                <div class="st-card__body">
                    <div class="st-grid2">
                        @foreach($sosmed as [$key, $label, $ikon, $contoh, $warna])
                            <div class="st-soc" style="--b: {{ $warna }}">
                                <div class="st-soc__top">
                                    <span class="st-soc__ic"><i class="fi {{ $ikon }}"></i></span>
                                    <label for="{{ $key }}"><b>{{ $label }}</b></label>
                                    <span class="st-soc__st" :class="isi('{{ $key }}') && 'is-on'" x-text="isi('{{ $key }}') ? 'Aktif' : 'Kosong'"></span>
                                </div>
                                <div class="st-field st-field--open">
                                    <input type="text" id="{{ $key }}" name="{{ $key }}" x-model="f.{{ $key }}" value="{{ $nilaiAwal[$key] }}" class="st-input @error($key) is-invalid @enderror" placeholder="{{ $contoh }}">
                                    <a x-show="url('{{ $key }}')" x-cloak :href="f.{{ $key }}" target="_blank" rel="noopener" class="st-open"><i class="fi fi-rs-arrow-up-right"></i> Buka</a>
                                </div>
                                @error($key)<p class="st-err"><i class="fi fi-rs-exclamation"></i> {{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                    <p class="st-hint">Gunakan link lengkap yang diawali https:// agar tombol di footer langsung membuka akun yang benar.</p>
                </div>
            </section>

            {{-- Simpan --}}
            <div class="st-save" :class="dirty && 'is-dirty'">
                <p class="st-save__msg">
                    <span class="st-save__dot"></span>
                    <span x-text="dirty ? 'Ada perubahan yang belum disimpan' : 'Semua data sudah tersimpan'"></span>
                </p>
                <div class="st-save__act">
                    <button type="button" class="st-btn st-btn--ghost" x-show="dirty" x-cloak @click="batal()"><i class="fi fi-rs-undo"></i> Batalkan</button>
                    <button type="submit" class="st-btn st-btn--primary" :disabled="saving">
                        <i class="fi fi-rs-disk"></i>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Pengaturan'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
