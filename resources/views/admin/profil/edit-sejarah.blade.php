@extends('admin.layouts.master')

@php
    $awal = [
        'judul'  => (string) old('title', $profile->title),
        'konten' => (string) old('content', $profile->content),
    ];
@endphp

@include('admin.partials.form-modern-style')

@section('title', 'Edit Sejarah')
@section('page_title', 'Edit Sejarah')

@include('admin.profil._sb-style')

@push('styles')
<style>
    .sj-tip { display: flex; align-items: flex-start; gap: .5rem; margin-top: .6rem; font-size: .75rem; line-height: 1.5; color: #64748b; }
    .sj-tip i { display: flex; margin-top: .15rem; color: #d4a73a; }
    .sj-tip b { color: #334155; }

    /* Pratinjau timeline (mengikuti halaman Profil) */
    .sj-pv { padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; min-height: 260px; }
    .sj-pv__title { text-align: center; font-size: 1.1rem; font-weight: 700; color: #042c57; }
    .sj-pv__line { width: 44px; height: 3px; margin: .45rem auto 1.1rem; border-radius: 9999px; background: linear-gradient(90deg, #d4a73a, #e8bf4a); }
    .sj-tl { display: grid; gap: .8rem; }
    .sj-tl__item { position: relative; display: grid; grid-template-columns: 32px minmax(0, 1fr); gap: .75rem; }
    .sj-tl__item:not(:last-child)::before { content: ''; position: absolute; left: 15px; top: 32px; bottom: -.8rem; width: 2px; background: #e2e8f0; }
    .sj-tl__dot { width: 32px; height: 32px; display: grid; place-items: center; border-radius: 9999px; background: linear-gradient(135deg, #042c57, #0A6AC9); color: #fff; font-size: .72rem; font-weight: 700; }
    .sj-tl__card { padding: .75rem .95rem; border-radius: 12px; background: #f8fafc; border: 1px solid #eef2f7; }
    .sj-tl__year { display: inline-block; padding: .1rem .5rem; border-radius: 6px; background: #fdf6e7; color: #b7862e; font-size: .68rem; font-weight: 700; }
    .sj-tl__title { margin-top: .3rem; font-size: .88rem; font-weight: 700; color: #0f172a; }
    .sj-tl__text { margin-top: .2rem; font-size: .8rem; line-height: 1.65; color: #475569; white-space: pre-line; }
    .sj-empty { padding: 2.5rem 1rem; text-align: center; color: #94a3b8; font-size: .8rem; }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('admin.profil.update', 'sejarah') }}" class="sb"
      x-data="sejarahForm(@js($awal))"
      @submit="sending = true; dirty = false">
    @csrf
    @method('PUT')

    {{-- Hero --}}
    <div class="sb-hero">
        <div class="sb-hero__main">
            <span class="sb-hero__icon"><i class="fi fi-rs-time-past"></i></span>
            <div>
                <p class="sb-hero__eyebrow">Profil Perusahaan</p>
                <h2 class="font-heading sb-hero__title">Sejarah PT PEMA</h2>
                <p class="sb-hero__sub">Tampil sebagai garis waktu di halaman Profil.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="sb-alert">
            <p class="font-semibold">Sejarah belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)<li>{{ $msg }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Satu kartu: judul + isi --}}
    <section class="sb-card" style="margin-top:1.25rem">
        <div class="sb-card__body" style="display:grid;gap:1.25rem">
            <div>
                <label for="title" class="sb-label"><span>Judul <small>(opsional)</small></span></label>
                <div class="sb-field @error('title') is-invalid @enderror">
                    <i class="fi fi-rs-heading"></i>
                    <input type="text" id="title" name="title" maxlength="255" x-model="f.judul" placeholder="Sejarah PT PEMA" autocomplete="off">
                </div>
                @error('title')<p class="sb-err">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="sb-label">
                    <label for="content">Isi Sejarah</label>
                    <div class="mf-tabs">
                        <button type="button" class="mf-tab" :class="!preview && 'is-active'" @click="preview = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                        <button type="button" class="mf-tab" :class="preview && 'is-active'" @click="preview = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                    </div>
                </div>

                <input type="hidden" id="content" name="content" value="{{ $awal['konten'] }}">
                <div class="mf-editor" x-show="!preview">
                    <trix-editor input="content" class="trix-content" placeholder="Tulis perjalanan PT PEMA..."
                                 @trix-initialize="sinkronAwal($event.target.value)"
                                 @trix-change="f.konten = $event.target.value"></trix-editor>
                </div>

                <div x-show="preview" x-cloak class="sj-pv">
                    <p class="font-heading sj-pv__title" x-text="f.judul.trim() || 'Sejarah PT PEMA'"></p>
                    <div class="sj-pv__line"></div>
                    <div class="sj-tl" x-show="tahap().length">
                        <template x-for="(t, i) in tahap()" :key="i">
                            <div class="sj-tl__item">
                                <span class="sj-tl__dot" x-text="i + 1"></span>
                                <div class="sj-tl__card">
                                    <span class="sj-tl__year" x-show="t.year" x-text="t.year"></span>
                                    <p class="sj-tl__title" x-show="t.title" x-text="t.title"></p>
                                    <p class="sj-tl__text" x-show="t.text" x-text="t.text"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <p class="sj-empty" x-show="!tahap().length">Belum ada isi sejarah.</p>
                </div>

                <p class="sj-tip"><i class="fi fi-rs-bulb"></i><span>Tekan <b>Enter dua kali</b> untuk memulai tahap baru. Opsional: tulis <b>tahun</b> di baris pertama dan <b>judul</b> di baris kedua agar muncul label tahun.</span></p>
                @error('content')<p class="sb-err">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    {{-- Bar simpan --}}
    <div class="sb-bar">
        <div class="sb-bar__status">
            <span class="sb-bar__dot" :class="dirty && 'is-dirty'"></span>
            <span class="truncate" x-text="dirty ? 'Ada perubahan yang belum disimpan' : 'Semua perubahan tersimpan'"></span>
        </div>
        <div class="sb-bar__acts">
            <a href="{{ route('admin.profil.index') }}" class="sb-btn sb-btn--ghost">Batal</a>
            <button type="submit" class="sb-btn sb-btn--primary" :disabled="sending">
                <i class="fi fi-rs-check"></i> <span x-text="sending ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function sejarahForm(awal) {
        return {
            f: { ...awal },
            awalJson: JSON.stringify(awal),
            preview: false,
            sending: false,
            dirty: false,
            init() {
                this.$watch('f', () => this.dirty = JSON.stringify(this.f) !== this.awalJson, { deep: true });
                window.addEventListener('beforeunload', e => { if (this.dirty && !this.sending) { e.preventDefault(); e.returnValue = ''; } });
            },
            // Trix merapikan HTML saat dimuat; jadikan hasilnya nilai awal agar tidak dianggap "berubah"
            sinkronAwal(v) {
                const a = JSON.parse(this.awalJson);
                a.konten = v;
                this.awalJson = JSON.stringify(a);
                this.f.konten = v;
            },
            // Sama dengan pembentukan timeline di halaman Profil
            tahap() {
                const d = document.createElement('div');
                d.innerHTML = (this.f.konten || '').replace(/<br\s*\/?>/gi, '\n').replace(/<\/(div|p|li|h[1-6])>/gi, '\n');
                return (d.textContent || '').trim().split(/\n\s*\n/).map(p => p.trim()).filter(Boolean).map(p => {
                    const lines = p.split('\n').map(l => l.trim()).filter(Boolean);
                    if (lines.length >= 2 && /^\d{4}([\s\-–\/]+\d{4})?$/u.test(lines[0])) {
                        return { year: lines[0], title: lines[1], text: lines.slice(2).join('\n') };
                    }
                    return { year: null, title: null, text: lines.join('\n') };
                });
            },
        };
    }
</script>
@endpush
