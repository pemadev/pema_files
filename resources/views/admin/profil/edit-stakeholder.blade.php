@extends('admin.layouts.master')

@php
    $awal = [
        'judul'   => (string) old('title', $profile->title),
        'konten'  => (string) old('content', $profile->content),
        'nama'    => (string) old('person_name', $profile->person_name),
        'jabatan' => (string) old('person_position', $profile->person_position),
    ];
    $fotoAwal = $profile->image_left ? asset('storage/' . $profile->image_left) : '';
@endphp

@include('admin.partials.form-modern-style')

@section('title', 'Edit Stakeholder')
@section('page_title', 'Edit Stakeholder')

@include('admin.profil._sb-style')

@push('styles')
<style>
    .sh-sep { height: 1px; background: #f1f5f9; }
    /* Foto stakeholder di halaman Profil berbentuk kotak membulat */
    .sb-photo--square .sb-photo__img { border-radius: 18px; }
    .sb-photo--square .sb-photo__img img, .sb-photo--square .sb-photo__empty { border-radius: 14px; }
    .sb-photo--square .sb-photo__cam { right: -6px; bottom: -6px; }
</style>
@endpush

@section('content')
@include('partials.word-content-style')
<form method="POST" action="{{ route('admin.profil.update', 'stakeholder') }}" enctype="multipart/form-data" class="sb"
      x-data="stakeholderForm(@js($awal), @js($fotoAwal))"
      @submit="sending = true; dirty = false">
    @csrf
    @method('PUT')

    {{-- Hero --}}
    <div class="sb-hero">
        <div class="sb-hero__main">
            <span class="sb-hero__icon"><i class="fi fi-rs-shield-check"></i></span>
            <div>
                <p class="sb-hero__eyebrow">Profil Perusahaan</p>
                <h2 class="font-heading sb-hero__title">Stakeholder / Pemegang Saham</h2>
                <p class="sb-hero__sub">Tampil di bagian Pemegang Saham pada halaman Profil.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="sb-alert">
            <p class="font-semibold">Stakeholder belum tersimpan, periksa kembali isian berikut:</p>
            <ul style="list-style:disc;padding-left:1.25rem;margin-top:.25rem">
                @foreach ($errors->all() as $msg)<li>{{ $msg }}</li>@endforeach
            </ul>
        </div>
    @endif

    <section class="sb-card" style="margin-top:1.25rem">
        <div class="sb-card__body" style="display:grid;gap:1.4rem">
            {{-- Judul --}}
            <div>
                <label for="title" class="sb-label"><span>Judul <small>(opsional)</small></span></label>
                <div class="sb-field @error('title') is-invalid @enderror">
                    <i class="fi fi-rs-heading"></i>
                    <input type="text" id="title" name="title" maxlength="255" x-model="f.judul" placeholder="Contoh: Pemangku Kepentingan PEMA" autocomplete="off">
                </div>
                @error('title')<p class="sb-err">{{ $message }}</p>@enderror
            </div>

            <div class="sh-sep"></div>

            {{-- Foto + nama + jabatan --}}
            <div class="sb-id">
                <div>
                    <div class="sb-photo sb-photo--square" :class="over && 'is-over'">
                        <div class="sb-photo__img">
                            <img x-show="foto" :src="foto" alt="Foto stakeholder">
                            <div x-show="!foto" class="sb-photo__empty"><i class="fi fi-rs-user"></i></div>
                            <span class="sb-photo__cam"><i class="fi fi-rs-camera"></i></span>
                        </div>
                        <p class="sb-photo__t" x-text="foto ? 'Ganti foto' : 'Pilih foto'"></p>
                        <p class="sb-photo__s">JPG/PNG/WebP · maks. 2MB</p>
                        <span class="sb-drop__file" x-show="namaFile" x-cloak x-text="namaFile"></span>
                        <input type="file" name="image_left" accept="image/jpeg,image/png,image/webp" title="Pilih atau seret foto"
                               @change="pilih($event)" @dragover="over = true" @dragleave="over = false" @drop="over = false">
                    </div>
                    @error('image_left')<p class="sb-err">{{ $message }}</p>@enderror
                </div>

                <div class="sb-id__fields">
                    <div>
                        <label for="person_name" class="sb-label"><span>Nama <small>(di bawah foto)</small></span></label>
                        <div class="sb-field @error('person_name') is-invalid @enderror">
                            <i class="fi fi-rs-user"></i>
                            <input type="text" id="person_name" name="person_name" maxlength="255" x-model="f.nama" placeholder="Contoh: H. Muzakir Manaf" autocomplete="off">
                        </div>
                        @error('person_name')<p class="sb-err">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="person_position" class="sb-label"><span>Jabatan <small>(di bawah nama)</small></span></label>
                        <div class="sb-field @error('person_position') is-invalid @enderror">
                            <i class="fi fi-rs-briefcase"></i>
                            <input type="text" id="person_position" name="person_position" maxlength="255" x-model="f.jabatan" placeholder="Contoh: Gubernur Aceh" autocomplete="off">
                        </div>
                        @error('person_position')<p class="sb-err">{{ $message }}</p>@enderror
                    </div>
                    <p class="sb-hint" style="margin-top:0">Kosongkan nama/jabatan bila tidak ingin ditampilkan di bawah foto.</p>
                </div>
            </div>

            <div class="sh-sep"></div>

            {{-- Isi --}}
            <div>
                <div class="sb-label">
                    <label for="content">Isi</label>
                    <div class="mf-tabs">
                        <button type="button" class="mf-tab" :class="!preview && 'is-active'" @click="preview = false"><i class="fi fi-rs-edit"></i> Tulis</button>
                        <button type="button" class="mf-tab" :class="preview && 'is-active'" @click="preview = true"><i class="fi fi-rs-eye"></i> Pratinjau</button>
                    </div>
                </div>
                <input type="hidden" id="content" name="content" value="{{ $awal['konten'] }}">
                <div class="mf-editor" x-show="!preview">
                    <trix-editor input="content" class="trix-content" placeholder="Tulis penjelasan tentang pemegang saham / pemangku kepentingan..."
                                 @trix-initialize="sinkronAwal($event.target.value)"
                                 @trix-change="f.konten = $event.target.value"></trix-editor>
                </div>
                <div x-show="preview" x-cloak class="mf-preview word-content">
                    <div x-html="f.konten || '<p style=&quot;color:#94a3b8&quot;>Belum diisi.</p>'"></div>
                </div>
                <p class="sb-hint">Bagian Pemegang Saham hanya tampil di website bila isi ini tidak kosong.</p>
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
    function stakeholderForm(awal, fotoAwal) {
        return {
            f: { ...awal },
            awalJson: JSON.stringify(awal),
            foto: fotoAwal,
            namaFile: '',
            over: false,
            fileBerubah: false,
            preview: false,
            sending: false,
            dirty: false,
            init() {
                this.$watch('f', () => this.cekDirty(), { deep: true });
                window.addEventListener('beforeunload', e => { if (this.dirty && !this.sending) { e.preventDefault(); e.returnValue = ''; } });
            },
            // Trix merapikan HTML saat dimuat; jadikan hasilnya nilai awal agar tidak dianggap "berubah"
            sinkronAwal(v) {
                const a = JSON.parse(this.awalJson);
                a.konten = v;
                this.awalJson = JSON.stringify(a);
                this.f.konten = v;
            },
            cekDirty() { this.dirty = this.fileBerubah || JSON.stringify(this.f) !== this.awalJson; },
            pilih(e) {
                const file = e.target.files[0];
                if (!file) return;
                this.namaFile = file.name;
                const r = new FileReader();
                r.onload = ev => this.foto = ev.target.result;
                r.readAsDataURL(file);
                this.fileBerubah = true;
                this.cekDirty();
            },
        };
    }
</script>
@endpush
