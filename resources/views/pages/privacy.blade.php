@extends('layouts.app')

@section('title', 'Kebijakan Privasi - PT PEMA')
@section('meta_description', 'Kebijakan Privasi PT Pembangunan Aceh (PEMA) mengenai pengumpulan, penggunaan, dan perlindungan data pribadi.')

@section('content')
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">Legal</span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">Kebijakan <span class="gradient-gold">Privasi</span></h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">PT Pembangunan Aceh (PEMA)</p>
        </div>
    </div>
</section>

<section class="pv-wrap">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="pv-updated"><i class="fi fi-rs-calendar"></i> Terakhir diperbarui: 2026</div>

        <article class="pv-sec">
            <h2><span>1</span> Pendahuluan</h2>
            <p>PT Pembangunan Aceh (PEMA) berkomitmen untuk melindungi privasi pengguna website ini. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi pribadi Anda sesuai dengan peraturan perundang-undangan yang berlaku di Indonesia.</p>
        </article>

        <article class="pv-sec">
            <h2><span>2</span> Informasi yang Kami Kumpulkan</h2>
            <p>Kami dapat mengumpulkan informasi berikut:</p>
            <ul class="pv-list">
                <li>Informasi identitas pribadi (nama, alamat email, nomor telepon)</li>
                <li>Informasi demografis (preferensi, minat)</li>
                <li>Data penggunaan website (cookies, alamat IP, jenis browser, halaman yang dikunjungi)</li>
                <li>Informasi lain yang relevan dengan survei dan/atau penawaran</li>
            </ul>
        </article>

        <article class="pv-sec">
            <h2><span>3</span> Penggunaan Informasi</h2>
            <p>Informasi yang kami kumpulkan digunakan untuk:</p>
            <ul class="pv-list">
                <li>Menyediakan dan memelihara layanan website</li>
                <li>Meningkatkan pengalaman pengguna</li>
                <li>Menghubungi Anda terkait pertanyaan atau permintaan</li>
                <li>Mengirimkan informasi terkait perusahaan dan kegiatan PEMA</li>
                <li>Menganalisis tren dan perilaku pengguna untuk pengembangan website</li>
            </ul>
        </article>

        <article class="pv-sec">
            <h2><span>4</span> Perlindungan Data</h2>
            <p>Kami berkomitmen untuk menjaga keamanan informasi pribadi Anda. Kami menerapkan langkah-langkah pengamanan fisik, elektronik, dan prosedural yang sesuai untuk melindungi data pribadi dari akses tidak sah, perubahan, pengungkapan, atau perusakan.</p>
        </article>

        <article class="pv-sec">
            <h2><span>5</span> Hak Anda</h2>
            <p>Anda berhak untuk mengakses, memperbaiki, atau menghapus data pribadi yang kami miliki. Anda juga dapat menarik persetujuan penggunaan data kapan saja dengan menghubungi kami melalui kontak yang tersedia di website ini.</p>
        </article>

        <article class="pv-sec">
            <h2><span>6</span> Perubahan Kebijakan</h2>
            <p>Kebijakan Privasi ini dapat diperbarui dari waktu ke waktu. Perubahan akan diumumkan melalui halaman ini dengan memperbarui tanggal "Terakhir diperbarui" di bagian atas.</p>
        </article>

        <article class="pv-sec">
            <h2><span>7</span> Kontak</h2>
            <p>Jika Anda memiliki pertanyaan mengenai Kebijakan Privasi ini, silakan hubungi kami melalui:</p>
            <div class="pv-contact">
                <a href="mailto:contact@pema.co.id"><i class="fi fi-rs-envelope"></i><div><small>Email</small>contact@pema.co.id</div></a>
                <a href="tel:065147414"><i class="fi fi-rs-phone-call"></i><div><small>Telepon</small>0651-47414</div></a>
                <div class="pv-contact__wide"><i class="fi fi-rs-marker"></i><div><small>Alamat</small>Rumah Budaya, Jl. Tgk Moh. Daud Beureueh, Kec. Kuta Alam, Kota Banda Aceh 23121</div></div>
            </div>
        </article>
    </div>
</section>

@push('styles')
<style>
    .pv-wrap { background: #f6f8fb; padding: 3rem 0 5rem; }
    @media (min-width: 1024px) { .pv-wrap { padding: 3.5rem 0 6rem; } }
    .pv-wrap i.fi { display: inline-flex; line-height: 1; }

    .pv-updated { display: inline-flex; align-items: center; gap: .45rem; margin-bottom: 1.25rem; padding: .4rem .85rem; border-radius: 999px; background: #fff; border: 1px solid #e8edf3; font-size: .8rem; color: #64748b; }
    .pv-updated i { color: #c99a3e; font-size: 12px; }

    .pv-sec { padding: 1.5rem 1.6rem; margin-bottom: 1rem; border-radius: 1.1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 640px) { .pv-sec { padding: 1.7rem 2rem; } }
    .pv-sec h2 { display: flex; align-items: center; gap: .75rem; margin-bottom: .8rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; color: #0f172a; }
    .pv-sec h2 span { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: grid; place-items: center; background: #eef4fc; color: #0A6AC9; font-size: .88rem; font-weight: 800; }
    .pv-sec p { font-size: .93rem; line-height: 1.8; color: #475569; }
    .pv-sec p + p { margin-top: .5rem; }

    .pv-list { display: flex; flex-direction: column; gap: .5rem; margin-top: .75rem; }
    .pv-list li { position: relative; padding-left: 1.6rem; font-size: .92rem; line-height: 1.7; color: #475569; }
    .pv-list li::before { content: ''; position: absolute; left: .2rem; top: .62rem; width: 7px; height: 7px; border-radius: 50%; background: #d4a73a; box-shadow: 0 0 0 3px rgba(212,167,58,.18); }

    .pv-contact { display: grid; gap: .7rem; margin-top: 1rem; }
    @media (min-width: 640px) { .pv-contact { grid-template-columns: 1fr 1fr; } .pv-contact__wide { grid-column: 1 / -1; } }
    .pv-contact > * { display: flex; align-items: flex-start; gap: .75rem; padding: .9rem 1rem; border-radius: .9rem; background: #f8fafc; border: 1px solid #eef0f3; font-size: .9rem; line-height: 1.55; color: #0f172a; }
    .pv-contact a { transition: border-color .25s, background-color .25s; }
    .pv-contact a:hover { border-color: #bcd4ef; background: #f3f8fe; }
    .pv-contact i { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: grid !important; place-items: center; background: #fff; border: 1px solid #e8edf3; color: #0A6AC9; font-size: 14px; }
    .pv-contact small { display: block; font-size: .7rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
</style>
@endpush
@endsection
