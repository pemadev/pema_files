@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan - PT PEMA')
@section('meta_description', 'Syarat dan Ketentuan penggunaan website PT Pembangunan Aceh (PEMA).')

@section('content')
<section class="relative pt-20 pb-16 lg:pb-20 bg-pema-800 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-20 w-80 h-80 bg-gold-500/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-pema-400/20 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="max-w-3xl">
            <div class="animate-fade-in-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-gold-400 text-sm font-medium">Legal</span>
            </div>
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">Syarat dan <span class="gradient-gold">Ketentuan</span></h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">PT Pembangunan Aceh (PEMA)</p>
        </div>
    </div>
</section>

<section class="pv-wrap">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="pv-meta">
            <span class="pv-updated"><i class="fi fi-rs-calendar"></i> Terakhir diperbarui: 2026</span>
        </div>

        <article class="pv-sec">
            <h2><span>1</span> Penerimaan Syarat</h2>
            <p>Dengan mengakses dan menggunakan website PT Pembangunan Aceh (PEMA), Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat oleh Syarat dan Ketentuan ini. Jika Anda tidak setuju dengan sebagian atau seluruh syarat, mohon untuk tidak menggunakan website ini.</p>
        </article>

        <article class="pv-sec">
            <h2><span>2</span> Penggunaan Website</h2>
            <p>Anda setuju untuk menggunakan website ini hanya untuk tujuan yang sah dan tidak melanggar hak pihak ketiga. Dilarang:</p>
            <ul class="pv-list">
                <li>Menggunakan website untuk kegiatan ilegal atau terlarang</li>
                <li>Mendistribusikan virus atau kode berbahaya lainnya</li>
                <li>Mengganggu atau membebani infrastruktur website secara berlebihan</li>
                <li>Mengakses area terbatas tanpa otorisasi</li>
            </ul>
        </article>

        <article class="pv-sec">
            <h2><span>3</span> Kekayaan Intelektual</h2>
            <p>Seluruh konten website ini, termasuk namun tidak terbatas pada teks, gambar, logo, grafik, audio, video, dan perangkat lunak, adalah milik PT PEMA atau pemberi lisensinya dan dilindungi oleh undang-undang hak cipta dan kekayaan intelektual yang berlaku. Dilarang mereproduksi, mendistribusikan, memodifikasi, atau menampilkan konten tanpa izin tertulis dari PT PEMA.</p>
        </article>

        <article class="pv-sec">
            <h2><span>4</span> Informasi dan Akurasi</h2>
            <p>Kami berusaha menyajikan informasi yang akurat dan terkini di website ini. Namun, kami tidak memberikan jaminan mengenai keakuratan, kelengkapan, atau keandalan informasi. Penggunaan informasi dari website ini sepenuhnya merupakan risiko Anda sendiri.</p>
        </article>

        <article class="pv-sec">
            <h2><span>5</span> Tautan ke Pihak Ketiga</h2>
            <p>Website ini mungkin berisi tautan ke website pihak ketiga yang tidak dikelola oleh PT PEMA. Kami tidak bertanggung jawab atas konten, kebijakan privasi, atau praktik website pihak ketiga.</p>
        </article>

        <article class="pv-sec">
            <h2><span>6</span> Pembatasan Tanggung Jawab</h2>
            <p>PT PEMA tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan menggunakan website ini.</p>
        </article>

        <article class="pv-sec">
            <h2><span>7</span> Perubahan Syarat</h2>
            <p>PT PEMA berhak mengubah Syarat dan Ketentuan ini sewaktu-waktu. Perubahan akan diumumkan melalui halaman ini. Penggunaan website setelah perubahan dianggap sebagai penerimaan terhadap syarat yang baru.</p>
        </article>

        <article class="pv-sec">
            <h2><span>8</span> Hukum yang Berlaku</h2>
            <p>Syarat dan Ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Negara Kesatuan Republik Indonesia.</p>
        </article>

        <article class="pv-sec">
            <h2><span>9</span> Kontak</h2>
            <p>Untuk pertanyaan mengenai Syarat dan Ketentuan ini, silakan hubungi:</p>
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

    .pv-meta { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.25rem; }
    .pv-updated { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 999px; background: #fff; border: 1px solid #e8edf3; font-size: .8rem; color: #64748b; }
    .pv-updated i { color: #c99a3e; font-size: 12px; }

    .pv-sec { padding: 1.5rem 1.6rem; margin-bottom: 1rem; border-radius: 1.1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 640px) { .pv-sec { padding: 1.7rem 2rem; } }
    .pv-sec h2 { display: flex; align-items: center; gap: .75rem; margin-bottom: .8rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; color: #0f172a; }
    .pv-sec h2 span { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: grid; place-items: center; background: #eef4fc; color: #0A6AC9; font-size: .88rem; font-weight: 800; }
    .pv-sec p { font-size: .93rem; line-height: 1.8; color: #475569; }
    .pv-sec p + p { margin-top: .5rem; }

    .pv-list { display: flex; flex-direction: column; gap: .45rem; margin: .6rem 0 .4rem; }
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
