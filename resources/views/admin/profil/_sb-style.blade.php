{{-- Gaya bersama form Profil (Sambutan, Sejarah) --}}
@push('styles')
<style>
    .sb { --sb-ease: cubic-bezier(.22,1,.36,1); max-width: 1180px; margin: 0 auto; padding-bottom: 1.5rem; }

    /* Hero */
    .sb-hero { position: relative; isolation: isolate; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem 1.6rem; border-radius: 1.4rem; background: linear-gradient(120deg, #031f40 0%, #053468 55%, #0a4f94 100%); color: #fff; box-shadow: 0 22px 40px -28px rgba(4,44,87,.8); }
    .sb-hero::before { content: ''; position: absolute; z-index: -1; right: -60px; top: 50%; width: 300px; aspect-ratio: 1; transform: translateY(-50%); background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .1; }
    .sb-hero::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: linear-gradient(90deg, transparent, #d4a73a 30%, #e8bf4a 50%, #d4a73a 70%, transparent); }
    .sb-hero__main { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .sb-hero__icon { width: 52px; height: 52px; flex-shrink: 0; display: grid; place-items: center; border-radius: 16px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); color: #e8bf4a; font-size: 20px; }
    .sb-hero__icon i, .sb-btn i { display: flex; }
    .sb-hero__eyebrow { font-size: .7rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #e8bf4a; }
    .sb-hero__title { font-size: 1.35rem; font-weight: 700; line-height: 1.25; }
    .sb-hero__sub { font-size: .82rem; color: rgba(255,255,255,.72); margin-top: .15rem; }
    .sb-btn { display: inline-flex; align-items: center; gap: .45rem; padding: .6rem 1rem; border-radius: 12px; font-size: .82rem; font-weight: 600; transition: background-color .2s, transform .2s var(--sb-ease), box-shadow .2s; }
    .sb-btn--ghost { background: #fff; border: 1px solid #e2e8f0; color: #475569; }
    .sb-btn--ghost:hover { background: #f8fafc; }
    .sb-btn--primary { background: #0A6AC9; color: #fff; box-shadow: 0 8px 18px -10px rgba(10,106,201,.9); }
    .sb-btn--primary:hover { background: #0859ab; transform: translate3d(0,-1px,0); }
    .sb-btn--primary:disabled { opacity: .6; cursor: wait; transform: none; }

    /* Layout: satu kolom, dikelompokkan Profil (atas) & Beranda (bawah) */
    .sb { max-width: 960px !important; }
    .sb-col { display: grid; gap: 1.1rem; }
    .sb-group { display: flex; align-items: center; gap: .85rem; margin: 1.75rem 0 .9rem; padding: .2rem .25rem .2rem 0; }
    .sb-group__icon { width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; font-size: 16px; box-shadow: 0 8px 16px -10px rgba(4,44,87,.8); }
    .sb-group--gold .sb-group__icon { background: linear-gradient(135deg, #b7862e, #e8bf4a); color: #042c57; box-shadow: 0 8px 16px -10px rgba(183,134,46,.9); }
    .sb-group__icon i, .sb-group__link i { display: flex; }
    .sb-group__title { font-weight: 700; color: #0f172a; font-size: 1.02rem; }
    .sb-group__sub { font-size: .78rem; color: #64748b; margin-top: .1rem; }
    .sb-group__link { margin-left: auto; flex-shrink: 0; display: inline-flex; align-items: center; gap: .35rem; padding: .45rem .8rem; border-radius: 10px; background: #fff; border: 1px solid #e2e8f0; color: #475569; font-size: .75rem; font-weight: 600; transition: background-color .15s, color .15s, border-color .15s; }
    .sb-group__link:hover { border-color: #0A6AC9; color: #0A6AC9; }
    .sb-group__link i { font-size: 11px; }

    /* Card */
    .sb-card { background: #fff; border: 1px solid #eef2f7; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .sb-card__head { display: flex; align-items: center; gap: .75rem; padding: 1.05rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .sb-card__num { width: 30px; height: 30px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: #eef4fc; color: #0A6AC9; font-size: .8rem; font-weight: 700; }
    .sb-card__num--gold { background: #fdf6e7; color: #b7862e; }
    .sb-card__title { font-weight: 700; color: #0f172a; font-size: .95rem; }
    .sb-card__sub { font-size: .75rem; color: #94a3b8; }
    .sb-card__badge { margin-left: auto; display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .6rem; border-radius: 9999px; font-size: .68rem; font-weight: 700; white-space: nowrap; }
    .sb-card__badge i { display: flex; font-size: 10px; }
    .sb-card__badge--ok { background: #ecfdf5; color: #059669; }
    .sb-card__badge--no { background: #f1f5f9; color: #94a3b8; }
    .sb-card__body { padding: 1.25rem; }

    /* Fields */
    .sb-label { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; font-size: .8rem; font-weight: 600; color: #334155; }
    .sb-label small { font-weight: 500; color: #94a3b8; }
    .sb-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .sb-field:hover { border-color: #cbd5e1; }
    .sb-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .sb-field > i { position: absolute; left: 14px; display: flex; color: #94a3b8; font-size: 15px; pointer-events: none; }
    .sb-field:focus-within > i { color: #0A6AC9; }
    .sb-field input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 0 !important; background: transparent; font-size: .9rem; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .sb-field.is-invalid, .sb-textarea.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .sb-hint { margin-top: .4rem; font-size: .72rem; color: #94a3b8; }
    .sb-err { margin-top: .35rem; font-size: .72rem; color: #ef4444; }
    .sb-row { display: grid; gap: 1rem; }
    @media (min-width: 640px) { .sb-row { grid-template-columns: 1fr 1fr; } }

    .sb-textarea { display: block; width: 100%; padding: .85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .9rem; line-height: 1.65; color: #0f172a; resize: vertical; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .sb-textarea:focus { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .sb-meter { height: 4px; margin-top: .5rem; border-radius: 9999px; background: #f1f5f9; overflow: hidden; }
    .sb-meter span { display: block; height: 100%; border-radius: inherit; transition: width .25s var(--sb-ease), background-color .25s; }
    .sb-count { font-size: .72rem; font-weight: 600; color: #94a3b8; }
    .sb-chip-btn { display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .6rem; border-radius: 8px; background: #f1f5f9; color: #475569; font-size: .7rem; font-weight: 600; transition: background-color .15s; }
    .sb-chip-btn:hover { background: #e2e8f0; }
    .sb-chip-btn i { display: flex; font-size: 10px; }

    /* Dropzone foto */
    .sb-drop { position: relative; display: flex; align-items: center; gap: 1rem; padding: .9rem; border: 1.5px dashed #cbd5e1; border-radius: 14px; background: #f8fafc; transition: border-color .2s, background-color .2s; }
    .sb-drop:hover, .sb-drop.is-over { border-color: #0A6AC9; background: #eef4fc; }
    .sb-drop input[type=file] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .sb-drop__img { width: 76px; height: 76px; flex-shrink: 0; border-radius: 9999px; padding: 3px; background: linear-gradient(135deg, #e8bf4a, #fff, #d4a73a); }
    .sb-drop__img img { width: 100%; height: 100%; object-fit: cover; border-radius: 9999px; border: 2px solid #fff; background: #e2e8f0; }
    .sb-drop__t { font-size: .82rem; font-weight: 600; color: #0f172a; }
    .sb-drop__t span { color: #0A6AC9; }
    .sb-drop__s { font-size: .72rem; color: #94a3b8; margin-top: .15rem; }
    .sb-drop__file { display: inline-flex; align-items: center; gap: .3rem; margin-top: .35rem; padding: .15rem .5rem; border-radius: 6px; background: #ecfdf5; color: #059669; font-size: .68rem; font-weight: 600; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Identitas: foto kiri, isian kanan */
    .sb-id { display: grid; gap: 1.25rem; }
    @media (min-width: 640px) { .sb-id { grid-template-columns: 190px minmax(0, 1fr); align-items: center; } }
    .sb-id__fields { display: grid; gap: 1rem; }
    .sb-photo { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 1.1rem .9rem 1rem; border: 1.5px dashed #cbd5e1; border-radius: 16px; background: #f8fafc; transition: border-color .2s, background-color .2s; }
    .sb-photo:hover, .sb-photo.is-over { border-color: #0A6AC9; background: #eef4fc; }
    .sb-photo input[type=file] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .sb-photo__img { position: relative; width: 112px; height: 112px; padding: 4px; border-radius: 9999px; background: linear-gradient(135deg, #e8bf4a, #fff, #d4a73a); box-shadow: 0 10px 20px -12px rgba(4,44,87,.5); }
    .sb-photo__img img { width: 100%; height: 100%; object-fit: cover; object-position: top; border-radius: 9999px; border: 3px solid #fff; background: #e2e8f0; }
    .sb-photo__empty { width: 100%; height: 100%; display: grid; place-items: center; border-radius: 9999px; background: #e2e8f0; color: #94a3b8; font-size: 30px; }
    .sb-photo__empty i, .sb-photo__cam i { display: flex; }
    .sb-photo__cam { position: absolute; right: 2px; bottom: 4px; width: 30px; height: 30px; display: grid; place-items: center; border-radius: 9999px; background: #0A6AC9; color: #fff; font-size: 12px; border: 2px solid #fff; box-shadow: 0 4px 10px -4px rgba(10,106,201,.8); transition: transform .2s var(--sb-ease); }
    .sb-photo:hover .sb-photo__cam { transform: scale(1.08); }
    .sb-photo__t { margin-top: .7rem; font-size: .8rem; font-weight: 700; color: #0A6AC9; }
    .sb-photo__s { font-size: .68rem; color: #94a3b8; margin-top: .1rem; }

    /* Pratinjau beranda */
    .sb-pv { position: relative; isolation: isolate; overflow: hidden; display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem 1.6rem; border-radius: 1.1rem; background: linear-gradient(135deg, #031f40 0%, #053468 55%, #0a4f94 100%); }
    .sb-pv::after { content: ""; position: absolute; z-index: -1; right: -50px; bottom: -60px; width: 220px; aspect-ratio: 1; background: url("{{ asset("img/pattern/motif-pema.png") }}") center / contain no-repeat; opacity: .4; }
    .sb-pv__photo { width: 128px; height: 128px; flex-shrink: 0; padding: 5px; border-radius: 9999px; background: linear-gradient(135deg, #e8bf4a, #fff, #d4a73a); box-shadow: 0 10px 24px -10px rgba(0,0,0,.5); }
    .sb-pv__photo img { width: 100%; height: 100%; object-fit: cover; border-radius: 9999px; border: 3px solid #042c57; background: #0a4f94; }
    .sb-pv__body { min-width: 0; }
    .sb-pv__mark { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 9px; background: rgba(255,255,255,.1); color: #e8bf4a; font-size: 11px; }
    .sb-pv__mark i { display: flex; }
    .sb-pv__text { margin-top: .5rem; color: #fff; font-size: .9rem; line-height: 1.6; font-weight: 500; word-break: break-word; }
    .sb-pv__who { margin-top: .75rem; padding-left: .6rem; border-left: 2px solid #e8bf4a; }
    .sb-pv__name { color: #fff; font-weight: 700; font-size: .8rem; }
    .sb-pv__pos { color: #e8bf4a; font-size: .72rem; margin-top: .1rem; }
    .sb-pv__btn { display: inline-flex; align-items: center; gap: .35rem; margin-top: .85rem; padding: .4rem .8rem; border-radius: 9px; background: #e8bf4a; color: #042c57; font-size: .7rem; font-weight: 700; }
    .sb-pv__btn i { display: flex; font-size: 9px; }
    @media (max-width: 639px) { .sb-pv { flex-direction: column; text-align: center; } .sb-pv__who { border-left: 0; padding-left: 0; } }


    .sb-warn { display: flex; gap: .55rem; align-items: flex-start; padding: .75rem .9rem; margin-bottom: 1rem; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: .78rem; }
    .sb-warn i { display: flex; margin-top: .15rem; }
    .sb-alert { padding: .9rem 1rem; margin-top: 1.25rem; border-radius: 14px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: .82rem; }

    /* Bar simpan */
    .sb-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; margin-top: 1.25rem; padding: .85rem 1rem .85rem 1.25rem; border-radius: 1.25rem; background: #fff; border: 1px solid #eef2f7; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .sb-bar__status { display: flex; align-items: center; gap: .5rem; font-size: .8rem; color: #64748b; min-width: 0; }
    .sb-bar__dot { width: 8px; height: 8px; flex-shrink: 0; border-radius: 9999px; background: #10b981; }
    .sb-bar__dot.is-dirty { background: #f59e0b; box-shadow: 0 0 0 4px rgba(245,158,11,.18); }
    .sb-bar__acts { margin-left: auto; display: flex; gap: .5rem; }
</style>
@endpush
