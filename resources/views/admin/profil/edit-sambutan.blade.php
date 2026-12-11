@extends('admin.layouts.master')

@php
    use Illuminate\Support\Facades\Schema;

    $adaKolomQuote = Schema::hasColumn($profile->getTable(), 'home_quote');
    $quoteDefault  = 'PT PEMA hadir sebagai Badan Usaha Milik Aceh (BUMA) dengan kepemilikan saham penuh oleh Pemerintah Aceh. Sejak resmi berdiri pada 05 April 2019, PT PEMA mengemban mandat strategis untuk mengoptimalkan potensi dan sumber daya daerah.';
    $fotoBawaanBeranda = asset('storage/team/ChatGPT Image Jul 21, 2026, 02_45_01 PM.png');

    // Data lama dari Trix bisa berisi tag HTML, jadi jabatan diambil teksnya saja
    $jabatanAwal = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', (string) old('content', $profile->content)))));

    $awal = [
        'nama'    => (string) old('title', $profile->title),
        'jabatan' => $jabatanAwal,
        'sambutan'=> (string) old('additional_info', $profile->additional_info),
        'quote'   => (string) old('home_quote', $adaKolomQuote ? $profile->home_quote : ''),
    ];
@endphp

@include('admin.partials.form-modern-style')

@section('title', 'Edit Sambutan')
@section('page_title', 'Edit Sambutan')

@include('admin.profil._sb-style')

@section('content')
@include('partials.word-content-style')
<form method="POST" action="{{ route('admin.profil.update', 'sambutan') }}" enctype="multipart/form-data" class="sb"
      x-data="sambutanForm(@js($awal), @js([
          'quoteDefault' => $quoteDefault,
          'fotoProfil'   => $profile->image ? asset('storage/' . $profile->image) : '',
          'fotoBeranda'  => $profile->image_left ? asset('storage/' . $profile->image_left) : $fotoBawaanBeranda,
          'adaKolom'     => $adaKolomQuote,
      ]))"
      @submit="sending = true; dirty = false">
    @csrf
    @method('PUT')

    {{-- Hero --}}
    <div class="sb-hero">
        <div class="sb-hero__main">
            <span class="sb-hero__icon"><i class="fi fi-rs-hand-wave"></i></span>
            <div>
                <p class="sb-hero__eyebrow">Profil Perusahaan</p>
                <h2 class="font-heading sb-hero__title">Sambutan Direktur Utama</h2>
                <p class="sb-hero__sub">Tampil di halaman Profil dan bagian kutipan di Beranda.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="sb-alert">
            <p class="font-semibold">Sambutan belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)<li>{{ $msg }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- ================= A. SAMBUTAN DI HALAMAN PROFIL ================= --}}
    <div class="sb-group">
        <span class="sb-group__icon"><i class="fi fi-rs-building"></i></span>
        <div class="min-w-0">
            <h3 class="sb-group__title">Sambutan di Halaman Profil</h3>
            <p class="sb-group__sub">Nama, jabatan, foto, dan kata sambutan lengkap di halaman Profil.</p>
        </div>
        <a href="{{ route('profil') }}#sambutan" target="_blank" class="sb-group__link"><i class="fi fi-rs-arrow-up-right-from-square"></i> Lihat</a>
    </div>

    <div class="sb-col">
        {{-- 1. Identitas & foto --}}
        <section class="sb-card">
            <div class="sb-card__head">
                <span class="sb-card__num">1</span>
                <div><h3 class="sb-card__title">Identitas & Foto Direktur</h3><p class="sb-card__sub">Nama, jabatan & foto dipakai di halaman Profil dan Beranda</p></div>
                <span class="sb-card__badge" :class="f.nama.trim() && f.jabatan.trim() ? 'sb-card__badge--ok' : 'sb-card__badge--no'">
                    <i class="fi" :class="f.nama.trim() && f.jabatan.trim() ? 'fi-rs-check' : 'fi-rs-minus-small'"></i>
                    <span x-text="f.nama.trim() && f.jabatan.trim() ? 'Lengkap' : 'Belum lengkap'"></span>
                </span>
            </div>
            <div class="sb-card__body sb-id">
                {{-- Foto (kiri, ringkas) --}}
                <div>
                    <div class="sb-photo" :class="over.profil && 'is-over'">
                        <div class="sb-photo__img">
                            <img x-show="foto.profil" :src="foto.profil" alt="Foto Direktur">
                            <div x-show="!foto.profil" class="sb-photo__empty"><i class="fi fi-rs-user"></i></div>
                            <span class="sb-photo__cam"><i class="fi fi-rs-camera"></i></span>
                        </div>
                        <p class="sb-photo__t" x-text="foto.profil ? 'Ganti foto' : 'Pilih foto'"></p>
                        <p class="sb-photo__s">JPG/PNG/WebP · maks. 5MB</p>
                        <span class="sb-drop__file" x-show="nama.profil" x-cloak x-text="nama.profil"></span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" title="Pilih atau seret foto"
                               @change="pilih($event, 'profil')" @dragover="over.profil = true" @dragleave="over.profil = false" @drop="over.profil = false">
                    </div>
                    @error('image')<p class="sb-err">{{ $message }}</p>@enderror
                </div>

                {{-- Nama & jabatan (kanan) --}}
                <div class="sb-id__fields">
                    <div>
                        <label for="title" class="sb-label">Nama Direktur</label>
                        <div class="sb-field @error('title') is-invalid @enderror">
                            <i class="fi fi-rs-user"></i>
                            <input type="text" id="title" name="title" maxlength="255" x-model="f.nama" placeholder="Contoh: Faisal Ilyas, S.E, M.M" autocomplete="off">
                        </div>
                        @error('title')<p class="sb-err">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="content" class="sb-label">Jabatan</label>
                        <div class="sb-field @error('content') is-invalid @enderror">
                            <i class="fi fi-rs-briefcase"></i>
                            <input type="text" id="content" name="content" maxlength="255" x-model="f.jabatan" placeholder="Contoh: Direktur Utama PT PEMA" autocomplete="off">
                        </div>
                        @error('content')<p class="sb-err">{{ $message }}</p>@enderror
                    </div>
                    <p class="sb-hint" style="margin-top:0"><i class="fi fi-rs-info" style="display:inline-flex;vertical-align:-1px;margin-right:.25rem"></i>Foto dipakai di halaman Profil & Beranda. Gunakan foto persegi (mis. 800×800) agar pas di bingkai bulat.</p>
                </div>
            </div>
        </section>

        {{-- 2. Kata sambutan --}}
        <section class="sb-card">
            <div class="sb-card__head">
                <span class="sb-card__num">2</span>
                <div><h3 class="sb-card__title">Kata Sambutan</h3><p class="sb-card__sub">Teks lengkap di halaman Profil</p></div>
                <div class="mf-tabs" style="margin-left:auto">
                    <button type="button" class="mf-tab" :class="!preview && 'is-active'" @click="preview = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                    <button type="button" class="mf-tab" :class="preview && 'is-active'" @click="preview = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                </div>
            </div>
            <div class="sb-card__body">
                <input type="hidden" id="additional_info" name="additional_info" value="{{ $awal['sambutan'] }}">
                <div class="mf-editor" x-show="!preview">
                    <trix-editor input="additional_info" class="trix-content" placeholder="Tulis kata sambutan Direktur Utama..."
                                 @trix-initialize="sinkronAwal($event.target.value)"
                                 @trix-change="f.sambutan = $event.target.value"></trix-editor>
                </div>
                <div x-show="preview" x-cloak class="mf-preview word-content">
                    <div x-html="f.sambutan || '<p style=&quot;color:#94a3b8&quot;>Belum diisi.</p>'"></div>
                </div>
                <p class="sb-hint" x-text="jumlahKata() + ' kata'"></p>
                @error('additional_info')<p class="sb-err">{{ $message }}</p>@enderror
            </div>
        </section>
    </div>

    {{-- ================= B. SAMBUTAN DI BERANDA ================= --}}
    <div class="sb-group sb-group--gold">
        <span class="sb-group__icon"><i class="fi fi-rs-home"></i></span>
        <div class="min-w-0">
            <h3 class="sb-group__title">Sambutan di Beranda</h3>
            <p class="sb-group__sub">Kutipan singkat pada bagian biru di halaman Beranda. Nama, jabatan & foto mengikuti isian di atas.</p>
        </div>
        <a href="{{ route('beranda') }}#kutipan-direktur" target="_blank" class="sb-group__link"><i class="fi fi-rs-arrow-up-right-from-square"></i> Lihat</a>
    </div>

    <div class="sb-col">
        <section class="sb-card">
            <div class="sb-card__head">
                <span class="sb-card__num sb-card__num--gold">3</span>
                <div><h3 class="sb-card__title">Kutipan Beranda</h3><p class="sb-card__sub">Kosongkan bila ingin memakai teks bawaan</p></div>
                <span class="sb-card__badge" :class="f.quote.trim() ? 'sb-card__badge--ok' : 'sb-card__badge--no'">
                    <i class="fi" :class="f.quote.trim() ? 'fi-rs-check' : 'fi-rs-info'"></i>
                    <span x-text="f.quote.trim() ? 'Kutipan sendiri' : 'Teks bawaan'"></span>
                </span>
            </div>
            <div class="sb-card__body" style="display:grid;gap:1.25rem">
                @unless($adaKolomQuote)
                    <div class="sb-warn" style="margin-bottom:0"><i class="fi fi-rs-info"></i> Kolom <code>home_quote</code> belum ada di database, jadi kutipan belum bisa disimpan.</div>
                @endunless

                <div>
                    <div class="sb-label">
                        <label for="home_quote">Kutipan Beranda <small>(opsional)</small></label>
                        <div class="flex items-center gap-2">
                            <button type="button" class="sb-chip-btn" x-show="!f.quote.trim()" @click="f.quote = cfg.quoteDefault"><i class="fi fi-rs-copy"></i> Pakai teks bawaan</button>
                            <button type="button" class="sb-chip-btn" x-show="f.quote.trim()" x-cloak @click="f.quote = ''"><i class="fi fi-rs-cross-small"></i> Kosongkan</button>
                            <span class="sb-count" :style="f.quote.length > 450 ? 'color:#d97706' : ''" x-text="f.quote.length + '/600'"></span>
                        </div>
                    </div>
                    <textarea id="home_quote" name="home_quote" rows="4" maxlength="600" x-model="f.quote" @disabled(! $adaKolomQuote)
                              class="sb-textarea @error('home_quote') is-invalid @enderror"
                              :placeholder="cfg.quoteDefault"></textarea>
                    <div class="sb-meter"><span :style="`width:${Math.min(100, f.quote.length / 6)}%; background:${f.quote.length > 450 ? '#f59e0b' : '#0A6AC9'}`"></span></div>
                    <p class="sb-hint">Idealnya 2–3 kalimat (± 200–400 karakter) agar tampil rapi.</p>
                    @error('home_quote')<p class="sb-err">{{ $message }}</p>@enderror
                </div>

                {{-- Pratinjau: tata letak mengikuti Beranda (foto kiri, kutipan kanan) --}}
                <div>
                    <p class="sb-label"><span>Pratinjau Beranda <small>(berubah otomatis)</small></span></p>
                    <div class="sb-pv">
                        <div class="sb-pv__photo"><img :src="foto.profil || cfg.fotoBeranda" alt="Foto Direktur"></div>
                        <div class="sb-pv__body">
                            <span class="sb-pv__mark"><i class="fi fi-rs-quote-right"></i></span>
                            <p class="sb-pv__text" x-text="f.quote.trim() || cfg.quoteDefault"></p>
                            <div class="sb-pv__who">
                                <p class="sb-pv__name" x-text="f.nama.trim() || 'Nama Direktur'"></p>
                                <p class="sb-pv__pos" x-text="f.jabatan.trim() || 'Direktur Utama'"></p>
                            </div>
                            <span class="sb-pv__btn">Sambutan Direktur <i class="fi fi-rs-arrow-right"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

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
    function sambutanForm(awal, cfg) {
        return {
            f: { ...awal },
            awalJson: JSON.stringify(awal),
            cfg,
            preview: false,
            sending: false,
            dirty: false,
            fileBerubah: false,
            foto: { profil: cfg.fotoProfil },
            nama: { profil: '' },
            over: { profil: false },
            init() {
                this.$watch('f', () => this.cekDirty(), { deep: true });
                window.addEventListener('beforeunload', e => { if (this.dirty && !this.sending) { e.preventDefault(); e.returnValue = ''; } });
            },
            // Trix merapikan HTML saat dimuat; jadikan hasilnya nilai awal agar tidak dianggap "berubah"
            sinkronAwal(v) {
                const a = JSON.parse(this.awalJson);
                a.sambutan = v;
                this.awalJson = JSON.stringify(a);
                this.f.sambutan = v;
            },
            cekDirty() { this.dirty = this.fileBerubah || JSON.stringify(this.f) !== this.awalJson; },
            pilih(e, jenis) {
                const file = e.target.files[0];
                if (!file) return;
                this.nama[jenis] = file.name;
                const r = new FileReader();
                r.onload = ev => this.foto[jenis] = ev.target.result;
                r.readAsDataURL(file);
                this.fileBerubah = true;
                this.cekDirty();
            },
            teksSambutan() { const d = document.createElement('div'); d.innerHTML = this.f.sambutan || ''; return (d.textContent || '').trim(); },
            adaSambutan() { return this.teksSambutan().length > 0; },
            jumlahKata() { const t = this.teksSambutan(); return t ? t.split(/\s+/).length : 0; },
            selesai() { return [this.f.nama.trim(), this.f.jabatan.trim(), this.adaSambutan(), this.f.quote.trim()].filter(Boolean).length; },
        };
    }
</script>
@endpush
