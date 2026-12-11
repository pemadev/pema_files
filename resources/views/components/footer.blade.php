<footer class="ft">
    @php
        $footerSettings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
        $tautan = [
            ['Beranda', route('beranda')],
            ['Artikel', route('berita.index')],
            ['Berita', route('berita.index')],
            ['Pengumuman', route('pengumuman.index')],
            ['Karir', route('karir')],
        ];
        $bidang = [
            ['Migas', route('bisnis.category', 'migas')],
            ['Agroindustri', route('bisnis.category', 'agroindustri')],
            ['Jasa & Perdagangan', route('bisnis.category', 'jasa')],
        ];
        $alamat = $footerSettings['alamat'] ?? 'Rumah Budaya, Jl. Tgk Moh. Daud Beureueh, Kec. Kuta Alam, Kota Banda Aceh 23121';
        $telepon = $footerSettings['telepon'] ?? '0651-47414';
        $email = $footerSettings['email'] ?? 'contact@pema.co.id';
        $fax = $footerSettings['fax'] ?? '0651-47414';
    @endphp

    <div class="ft-glow" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Konten utama --}}
        <div class="ft-grid">

            <!-- Profil singkat -->
            <div class="ft-brand">
                <a href="{{ route('beranda') }}" class="inline-flex" aria-label="Beranda PT PEMA">
                    <img src="{{ asset('logo-pema.webp') }}" alt="PT PEMA" class="ft-logo">
                </a>
                <p class="ft-text">
                    Badan Usaha Milik Daerah Aceh yang bergerak di bidang Migas, Agroindustri, serta Jasa &amp; Perdagangan untuk meningkatkan pembangunan dan perekonomian Aceh.
                </p>
                <div class="ft-social">
                    <a href="{{ $footerSettings['instagram'] ?? '#' }}" target="_blank" rel="noopener" class="ft-ibtn" style="--h:#e1306c" aria-label="Instagram">
                        <i class="fi fi-brands-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@ptpema" target="_blank" rel="noopener" class="ft-ibtn" style="--h:#111827" aria-label="TikTok">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.82c-.9-.88-1.44-2.06-1.5-3.32V2h-3.4v13.4a2.59 2.59 0 1 1-1.83-2.47V9.4a5.99 5.99 0 0 0-1.17-.12A6.02 6.02 0 1 0 14.7 15.4V9.68a7.87 7.87 0 0 0 4.6 1.47V7.75c-1.01 0-2-.31-2.83-.89-.28-.2-.55-.42-.87-.85z"/></svg>
                    </a>
                    <a href="{{ $footerSettings['youtube'] ?? '#' }}" target="_blank" rel="noopener" class="ft-ibtn" style="--h:#ff0000" aria-label="YouTube">
                        <i class="fi fi-brands-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Link umum -->
            <nav aria-label="Link umum">
                <h4 class="ft-title">Link Umum</h4>
                <ul class="ft-list">
                    @foreach($tautan as [$label, $url])
                        <li><a href="{{ $url }}" class="ft-link">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <!-- Bidang usaha -->
            <nav aria-label="Bidang usaha">
                <h4 class="ft-title">Bidang Usaha</h4>
                <ul class="ft-list">
                    @foreach($bidang as [$label, $url])
                        <li><a href="{{ $url }}" class="ft-link">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <!-- Kontak -->
            <div>
                <h4 class="ft-title">Kontak</h4>
                <ul class="ft-contact">
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-marker"></i></span>
                        <span class="ft-ctext">{{ $alamat }}</span>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-phone-call"></i></span>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telepon) }}" class="ft-ctext ft-ctext--link"><small>Telepon</small>{{ $telepon }}</a>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-envelope"></i></span>
                        <a href="mailto:{{ $email }}" class="ft-ctext ft-ctext--link"><small>Email</small>{{ $email }}</a>
                    </li>
                    <li>
                        <span class="ft-cicon"><i class="fi fi-rs-fax"></i></span>
                        <span class="ft-ctext"><small>Fax</small>{{ $fax }}</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Sertifikasi & aplikasi --}}
        <div class="ft-extra">
            <div class="ft-extra__item">
                <span class="ft-extra__lbl">Sertifikasi</span>
                <a href="{{ asset('files/sertifikat-iso-9001-2015.pdf') }}" target="_blank" rel="noopener" class="ft-badge" aria-label="Sertifikat ISO 9001:2015" title="Lihat Sertifikat ISO 9001:2015">
                    <span class="ft-badge__ic ft-badge__ic--gold"><i class="fi fi-rs-badge-check"></i></span>
                    <span class="ft-badge__txt"><small>Tersertifikasi</small><b>ISO 9001</b></span>
                </a>
            </div>

            <div class="ft-extra__item">
                <span class="ft-extra__lbl">Download Aplikasi PPID</span>
                <div class="ft-extra__row">
                    <a href="https://apps.apple.com/id/app/harmoni/id6754546755?l=id" target="_blank" rel="noopener" class="ft-badge ft-badge--app" style="--h:linear-gradient(135deg,#1ec2fd,#0a6cf0); --hb:#1a9bf5" aria-label="Unduh di App Store">
                        <span class="ft-badge__ic">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                        </span>
                        <span class="ft-badge__txt"><small>Unduh di</small><b>App Store</b></span>
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=com.pema.attendance_app_2&hl=id" target="_blank" rel="noopener" class="ft-badge ft-badge--app" style="--h:linear-gradient(135deg,#34a853 0%,#00a173 45%,#1a73e8 100%); --hb:#34a853" aria-label="Unduh di Google Play">
                        <span class="ft-badge__ic">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3.18 23.76c.3.17.65.19.97.07l.1-.06 11.05-6.37-2.38-2.38-9.74 8.74zM.75 1.93C.44 2.3.25 2.83.25 3.49v17.02c0 .66.19 1.19.5 1.56l.08.08 9.54-9.54v-.22L.83 1.85l-.08.08zM20.12 9.84l-2.55-1.47-2.69 2.69 2.69 2.68 2.57-1.48c.73-.42.73-1.1-.02-1.42zM3.18.24L13.92 6.6l-2.38 2.38L2.25.31c.28-.18.63-.2.93-.07z"/></svg>
                        </span>
                        <span class="ft-badge__txt"><small>Unduh di</small><b>Google Play</b></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="ft-bottom">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="ft-bottom__in">
                <p class="ft-copy">&copy; {{ date('Y') }} PT Pembangunan Aceh (PEMA). All rights reserved.</p>
                <div class="ft-legal">
                    <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('policy') }}">Kebijakan Privasi Aplikasi</a>
                    <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                </div>            </div>
        </div>
    </div>
</footer>

<style>
    .ft { --ft-ease: cubic-bezier(.22, 1, .36, 1); position: relative; overflow: hidden; isolation: isolate; color: #fff; background: linear-gradient(180deg, #042c57 0%, #03244a 60%, #021b38 100%); }
    .ft i.fi { display: inline-flex; line-height: 1; }
    .ft::before { content: ''; position: absolute; z-index: -1; right: -140px; bottom: -120px; width: 520px; aspect-ratio: 1; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .05; }
    .ft::after { content: ''; position: absolute; z-index: -1; left: 0; right: 0; top: 0; height: 3px; background: linear-gradient(90deg, transparent, #d4a73a 30%, #e8bf4a 50%, #d4a73a 70%, transparent); opacity: .85; }
    .ft-glow { position: absolute; z-index: -1; left: -160px; top: -160px; width: 460px; height: 460px; border-radius: 50%; background: radial-gradient(circle, rgba(10,106,201,.35), transparent 70%); pointer-events: none; }


    /* ===== Grid utama ===== */
    .ft-grid { display: grid; gap: 2.5rem; grid-template-columns: 1fr; padding: 3.25rem 0 2.75rem; }
    @media (min-width: 640px) { .ft-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .ft-grid { grid-template-columns: 1.45fr .8fr .9fr 1.35fr; gap: 3rem; } }

    .ft-logo { height: 50px; width: auto; filter: brightness(0) invert(1); opacity: .95; transition: opacity .3s; }
    .ft-logo:hover { opacity: 1; }
    .ft-text { margin-top: 1.1rem; max-width: 22rem; font-size: .89rem; line-height: 1.8; color: rgba(255,255,255,.66); }

    .ft-title { position: relative; margin-bottom: 1.15rem; padding-bottom: .65rem; font-size: .8rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #fff; }
    .ft-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 26px; height: 3px; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }

    /* Tautan */
    .ft-list { display: flex; flex-direction: column; gap: .15rem; }
    .ft-link { display: inline-flex; align-items: center; gap: .6rem; padding: .32rem 0; font-size: .89rem; color: rgba(255,255,255,.68); transition: color .3s, transform .45s var(--ft-ease); }
    .ft-link::before { content: ''; width: 5px; height: 5px; flex-shrink: 0; border-radius: 9999px; background: rgba(232,191,74,.55); transition: width .45s var(--ft-ease), background-color .3s; }
    .ft-link:hover { color: #fff; transform: translate3d(3px,0,0); }
    .ft-link:hover::before { width: 14px; background: #e8bf4a; }

    /* Sosial */
    .ft-social { display: flex; gap: .55rem; margin-top: 1.4rem; }
    .ft-ibtn { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.85); transition: background-color .3s, color .3s, border-color .3s, transform .45s var(--ft-ease); }
    .ft-ibtn i { font-size: 16px; }
    .ft-ibtn svg { width: 17px; height: 17px; }
    .ft-ibtn:hover { background: var(--h, #e8bf4a); border-color: var(--h, #e8bf4a); color: #fff; transform: translate3d(0,-3px,0); }

    /* Kontak */
    .ft-contact { display: flex; flex-direction: column; gap: .85rem; }
    .ft-contact li { display: flex; align-items: flex-start; gap: .8rem; }
    .ft-cicon { width: 36px; height: 36px; flex-shrink: 0; border-radius: 11px; display: grid; place-items: center; background: rgba(232,191,74,.1); border: 1px solid rgba(232,191,74,.18); color: #e8bf4a; font-size: 14px; transition: background-color .3s, color .3s; }
    .ft-contact li:hover .ft-cicon { background: #e8bf4a; color: #042c57; }
    .ft-ctext { display: flex; flex-direction: column; padding-top: .1rem; font-size: .88rem; line-height: 1.55; color: rgba(255,255,255,.75); word-break: break-word; }
    .ft-contact li:first-child .ft-ctext { padding-top: .35rem; }
    .ft-ctext small { font-size: .68rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: rgba(255,255,255,.42); }
    .ft-ctext--link { transition: color .3s; }
    .ft-ctext--link:hover { color: #e8bf4a; }

    /* ===== Sertifikasi & aplikasi ===== */
    .ft-extra { display: flex; flex-wrap: wrap; align-items: center; gap: 1.25rem 2.5rem; padding: 1.5rem 0 2rem; border-top: 1px solid rgba(255,255,255,.08); }
    .ft-extra__item { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1rem; }
    .ft-extra__lbl { font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.45); }
    .ft-extra__row { display: flex; flex-wrap: wrap; gap: .6rem; }
    .ft-badge { display: inline-flex; align-items: center; gap: .65rem; height: 50px; padding: 0 1rem 0 .45rem; border-radius: 13px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); transition: background-color .3s, border-color .3s, transform .45s var(--ft-ease); }
    .ft-badge:hover { background: rgba(255,255,255,.12); border-color: rgba(232,191,74,.45); transform: translate3d(0,-2px,0); }
    .ft-badge__ic { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; background: rgba(255,255,255,.1); color: #fff; font-size: 16px; }
    .ft-badge__ic svg { width: 18px; height: 18px; }
    .ft-badge__ic--gold { background: linear-gradient(135deg, #e8bf4a, #d4a73a); color: #042c57; }
    .ft-badge__txt { display: flex; flex-direction: column; line-height: 1.2; }
    .ft-badge__txt small { font-size: .66rem; color: rgba(255,255,255,.55); }
    .ft-badge__txt b { font-size: .88rem; font-weight: 600; color: #fff; }

    /* ===== Bilah bawah ===== */
    .ft-bottom { border-top: 1px solid rgba(255,255,255,.08); background: rgba(0,0,0,.14); }
    .ft-bottom__in { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .9rem 1.5rem; padding: 1.25rem 0; }
    .ft-copy { font-size: .82rem; color: rgba(255,255,255,.5); }
    .ft-legal { display: flex; flex-wrap: wrap; gap: .4rem 1.4rem; margin-left: auto; }
    .ft-legal a { font-size: .82rem; color: rgba(255,255,255,.5); transition: color .3s; }
    .ft-legal a:hover { color: #e8bf4a; }
    @media (max-width: 767px) {
        .ft-bottom__in { flex-direction: column; text-align: center; }
        .ft-legal { margin-left: 0; justify-content: center; }
    }
    @media (hover: none) { .ft-ibtn:hover, .ft-badge:hover, .ft-link:hover { transform: none; } }

    /* ===== Versi ringkas: footer lebih pendek & menu lebih rapat ===== */

    .ft-grid { padding: 3.4rem 0 2.25rem; gap: 2rem; }
    @media (min-width: 1024px) { .ft-grid { grid-template-columns: 1.4fr .75fr .85fr 1.3fr; gap: 2.25rem; } }
    .ft-logo { height: 60px; }
    @media (max-width: 640px) { .ft-logo { height: 52px; } }
    @media (min-width: 640px) { .ft-brand { margin-top: -1.1rem; } }
    .ft-brand .ft-text { margin-top: .6rem; }
    .ft-text { margin-top: .8rem; font-size: .84rem; line-height: 1.7; }
    .ft-social { margin-top: 1rem; gap: .45rem; }
    .ft-ibtn { width: 36px; height: 36px; border-radius: 10px; }
    .ft-ibtn i { font-size: 14px; }
    .ft-ibtn svg { width: 15px; height: 15px; }

    .ft-title { margin-bottom: .8rem; padding-bottom: .5rem; font-size: .76rem; }
    .ft-list { gap: 0; }
    .ft-link { padding: .18rem 0; font-size: .85rem; line-height: 1.5; }

    .ft-contact { gap: .55rem; }
    .ft-cicon { width: 30px; height: 30px; border-radius: 9px; font-size: 12px; }
    .ft-ctext { font-size: .84rem; line-height: 1.45; padding-top: 0; }
    .ft-contact li:first-child .ft-ctext { padding-top: .3rem; }
    .ft-ctext small { font-size: .62rem; }

    .ft-extra { padding: 1.4rem 0 1.75rem; gap: .9rem 2rem; }
    .ft-badge { height: 42px; padding: 0 .85rem 0 .35rem; border-radius: 11px; }
    .ft-badge__ic { width: 32px; height: 32px; border-radius: 9px; font-size: 14px; }
    .ft-badge__ic svg { width: 15px; height: 15px; }
    .ft-badge__txt b { font-size: .82rem; }
    .ft-extra__lbl { font-size: .68rem; }

    .ft-bottom__in { padding: 1.15rem 0; }
    .ft-copy, .ft-legal a { font-size: .78rem; }
</style>

<style>
    /* Hover berwarna untuk badge unduh aplikasi (mirip ikon sosial media) */
    .ft-badge--app .ft-badge__ic { transition: background .35s ease, color .35s ease, transform .45s cubic-bezier(.22,1,.36,1), box-shadow .35s ease; }
    .ft-badge--app:hover { border-color: var(--hb); background: color-mix(in srgb, var(--hb) 14%, transparent); }
    .ft-badge--app:hover .ft-badge__ic { background: var(--h); color: #fff; transform: scale(1.06); box-shadow: 0 8px 18px -8px var(--hb); }
    .ft-badge--app:hover .ft-badge__txt b { color: #fff; }
</style>
