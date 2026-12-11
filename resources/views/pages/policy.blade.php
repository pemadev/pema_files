@extends('layouts.app')

@section('title', 'Kebijakan Privasi Aplikasi - PT PEMA')
@section('meta_description', 'Kebijakan Privasi Harmoni - HR & Monitoring Informasi PT Pembangunan Aceh (PEMA) mengenai pengumpulan, penggunaan, dan perlindungan data pribadi.')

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
            <h1 class="animate-fade-in-up delay-100 text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-white mt-4 mb-4">Kebijakan Privasi <span class="gradient-gold">Aplikasi</span></h1>
            <p class="animate-fade-in-up delay-200 text-gray-300 text-lg max-w-2xl">Harmoni &ndash; HR &amp; Monitoring Informasi | PT Pembangunan Aceh (PEMA)</p>
        </div>
    </div>
</section>

<section class="pv-wrap">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="pv-meta">
            <span class="pv-updated"><i class="fi fi-rs-calendar"></i> Terakhir diperbarui: Oktober 28, 2025</span>
            <span class="pv-updated"><strong>Effective Date:</strong> 28/10/2025</span>
            <span class="pv-updated"><strong>Last Updated:</strong> 25/11/2025</span>
        </div>

        <article class="pv-sec">
            <p class="pv-lead">Privacy Policy &ndash; Harmoni | HR &amp; Monitoring Informasi</p>
            <p>Harmoni (&ldquo;Aplikasi&rdquo;) menghormati privasi pengguna (&ldquo;Anda&rdquo;) dan berkomitmen melindungi seluruh data pribadi yang diberikan melalui layanan aplikasi, termasuk fitur internal perusahaan (HR/Absensi) dan layanan publik (PPID).</p>
            <p>Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi data Anda.</p>
        </article>

        {{-- 1 --}}
        <article class="pv-sec">
            <h2><span>1</span> Informasi yang Kami Kumpulkan</h2>
            <p>Aplikasi menyediakan dua kategori layanan: Layanan HR Internal dan Layanan Publik PPID. Jenis data yang dikumpulkan berbeda sesuai layanan yang digunakan.</p>

            <h3>1.1. Informasi untuk Layanan HR Internal</h3>

            <p class="pv-label">a. Informasi Akun Karyawan</p>
            <ul class="pv-list">
                <li>Nama lengkap</li>
                <li>Email</li>
                <li>Nomor telepon (opsional)</li>
                <li>ID Karyawan / NIK Internal</li>
                <li>Jabatan &amp; divisi (jika disediakan perusahaan)</li>
            </ul>

            <p class="pv-label">b. Informasi Lokasi</p>
            <ul class="pv-list">
                <li>Lokasi GPS akurat saat check-in/check-out</li>
                <li>Tidak digunakan untuk pelacakan atau iklan</li>
            </ul>

            <p class="pv-label">c. Data Aktivitas</p>
            <ul class="pv-list">
                <li>Riwayat presensi</li>
                <li>Riwayat cuti dan izin</li>
                <li>Waktu login dan logout</li>
            </ul>

            <p class="pv-label">d. Data Teknis</p>
            <ul class="pv-list">
                <li>Jenis perangkat</li>
                <li>Versi OS</li>
                <li>Crash log</li>
            </ul>

            <p class="pv-label">e. Data Wajah (Face Data) untuk Verifikasi Presensi</p>
            <p>Data wajah (face embedding dan foto registrasi) disimpan hanya selama karyawan masih aktif bekerja dan menggunakan fitur presensi. Data ini diperlukan karena sistem presensi berbasis pencocokan wajah membutuhkan data referensi untuk memverifikasi identitas pengguna setiap kali melakukan check-in/check-out.</p>
            <p>Kami tidak menyimpan data wajah tanpa batas waktu (<em>not stored indefinitely</em>).</p>
            <p>Data wajah akan dihapus secara permanen ketika:</p>
            <ul class="pv-list">
                <li>karyawan resign,</li>
                <li>akun karyawan dinonaktifkan, atau</li>
                <li>karyawan mengajukan permintaan penghapusan data wajah melalui admin HR.</li>
            </ul>
            <p>Foto wajah yang diambil saat presensi tidak pernah disimpan. Foto tersebut digunakan satu kali untuk proses pencocokan lokal, kemudian langsung dihapus.</p>
            <p>Aplikasi mengumpulkan data wajah hanya pada proses registrasi wajah, berupa:</p>
            <ul class="pv-list">
                <li>Foto wajah pada saat registrasi</li>
                <li>Data embedding wajah (non-biometric facial feature vector) yang dihasilkan Google ML Kit</li>
                <li>Landmark wajah non-biometrik</li>
            </ul>
            <p>Kami tidak mengumpulkan:</p>
            <ul class="pv-list">
                <li>Apple Face ID template</li>
                <li>Depth data</li>
                <li>Geometri wajah dari perangkat</li>
                <li>Foto absen harian (foto saat presensi tidak disimpan, hanya diproses untuk pencocokan)</li>
            </ul>

            <h3>1.2 Informasi untuk Layanan Publik PPID</h3>
            <p>PPID adalah layanan publik untuk permohonan informasi sesuai UU Keterbukaan Informasi Publik.</p>
            <p>Data yang dikumpulkan:</p>

            <p class="pv-label">a. Registrasi Pengguna Publik</p>
            <ul class="pv-list">
                <li>Nama lengkap</li>
                <li>Email</li>
                <li>Password</li>
            </ul>

            <p class="pv-label">b. Data Profil Lanjutan</p>
            <ul class="pv-list">
                <li>Nomor KTP</li>
                <li>Nomor telepon</li>
                <li>Kategori pemohon (perorangan, kelompok, badan hukum, dll.)</li>
                <li>Alamat lengkap: Kelurahan/Desa, Kecamatan, Kabupaten/Kota, Provinsi, Kode Pos</li>
                <li>Dokumen foto/identitas (PDF)</li>
                <li>Surat Pengantar dari Instansi (PDF)</li>
            </ul>
            <p>Seluruh file PDF disimpan pada server internal perusahaan dan tidak dibagikan ke pihak eksternal.</p>

            <p class="pv-label">c. Formulir Permohonan Informasi Publik</p>
            <ul class="pv-list">
                <li>Detail permohonan</li>
                <li>Alasan permohonan</li>
                <li>Dokumen pendukung (jika ada)</li>
            </ul>

            <p class="pv-label">d. Formulir Keberatan</p>
            <ul class="pv-list">
                <li>Alasan keberatan</li>
                <li>Dokumen pendukung</li>
            </ul>

            <p class="pv-label">e. Data Pengiriman Jawaban</p>
            <ul class="pv-list">
                <li>Metode pengiriman (ambil langsung, pos, kurir, email)</li>
                <li>Format jawaban (hardcopy/softcopy)</li>
            </ul>
            <p>PPID tidak menggunakan face recognition, biometrik, atau face embedding.</p>
        </article>

        {{-- 2 --}}
        <article class="pv-sec">
            <h2><span>2</span> Bagaimana Kami Menggunakan Informasi Anda</h2>

            <h3>2.1 Untuk Layanan HR Internal</h3>
            <ul class="pv-list">
                <li>Verifikasi identitas karyawan saat presensi</li>
                <li>Verifikasi lokasi presensi</li>
                <li>Pengelolaan data presensi, cuti, izin, dan laporan HR</li>
                <li>Meningkatkan keamanan sistem</li>
                <li>Keperluan audit internal</li>
            </ul>

            <h3>2.2 Untuk Layanan PPID</h3>
            <ul class="pv-list">
                <li>Memverifikasi identitas pemohon informasi</li>
                <li>Memproses permohonan informasi publik</li>
                <li>Memproses keberatan</li>
                <li>Mengirimkan jawaban permohonan</li>
                <li>Keperluan pelaporan PPID sesuai UU No. 14 Tahun 2008</li>
                <li>Peningkatan kualitas layanan publik</li>
            </ul>
        </article>

        {{-- 3 --}}
        <article class="pv-sec">
            <h2><span>3</span> Berbagi Data dengan Pihak Ketiga</h2>
            <p>Kami hanya membagikan data dalam kondisi berikut:</p>

            <h3>3.1 HR Internal</h3>
            <ul class="pv-list">
                <li>Dengan perusahaan Anda sebagai pengelola data kepegawaian</li>
                <li>Dengan penyedia layanan server/hosting yang terikat kewajiban kerahasiaan</li>
            </ul>

            <h3>3.2 PPID</h3>
            <ul class="pv-list">
                <li>Tidak ada data PPID yang dibagikan kepada pihak eksternal</li>
                <li>Data hanya dapat diakses oleh petugas internal dengan role admin_ppid</li>
                <li>Akses dilakukan melalui sistem internal perusahaan (intranet)</li>
            </ul>

            <h3>3.3 Legal</h3>
            <p>Jika diwajibkan oleh peraturan perundang-undangan.</p>
        </article>

        {{-- 4 --}}
        <article class="pv-sec">
            <h2><span>4</span> Keamanan Data</h2>
            <p>Kami menerapkan langkah-langkah berikut:</p>
            <ul class="pv-list">
                <li>Enkripsi data wajah dan data sensitif lainnya</li>
                <li>Pembatasan akses berbasis role (RBAC)</li>
                <li>Akses PPID hanya oleh admin internal perusahaan</li>
                <li>Penyimpanan file dokumen pada server aman</li>
                <li>Pemantauan dan audit keamanan berkala</li>
            </ul>
        </article>

        {{-- 5 --}}
        <article class="pv-sec">
            <h2><span>5</span> Hak Pengguna</h2>

            <h3>5.1 Pengguna HR</h3>
            <ul class="pv-list">
                <li>Mengakses dan memperbarui informasi pribadi</li>
                <li>Meminta penghapusan data wajah</li>
                <li>Mengelola izin lokasi &amp; kamera</li>
                <li>Menghapus akun melalui admin HR</li>
            </ul>

            <h3>5.2 Pengguna PPID</h3>
            <ul class="pv-list">
                <li>Mengakses dan memperbarui data profil</li>
                <li>Melihat riwayat permohonan</li>
                <li>Menghapus akun dan dokumen melalui admin PPID</li>
                <li>Mengajukan keberatan</li>
            </ul>
        </article>

        {{-- 6 --}}
        <article class="pv-sec">
            <h2><span>6</span> Penyimpanan dan Retensi Data</h2>

            <h3>6.1 HR Internal</h3>
            <p>Data wajah (face embedding dan foto registrasi) disimpan untuk tujuan verifikasi presensi selama karyawan masih aktif bekerja.</p>
            <p>Untuk memenuhi standar privasi, data wajah tidak disimpan tanpa batas waktu. Retensi data mengikuti ketentuan berikut:</p>
            <ul class="pv-list">
                <li>Data wajah disimpan selama masa aktif karyawan, dan</li>
                <li>Dihapus secara permanen dalam waktu maksimal 30 hari setelah: karyawan resign, akun dinonaktifkan, atau karyawan meminta penghapusan data wajah kepada admin HR.</li>
            </ul>
            <p>Periode retensi tambahan selama 30 hari diperlukan untuk memastikan proses administrasi HR selesai dan untuk mencegah masalah verifikasi presensi yang tertunda.</p>
            <p>Foto wajah saat presensi tidak pernah disimpan. Foto tersebut hanya digunakan sekali untuk pencocokan dan langsung dihapus.</p>

            <h3>6.2 PPID</h3>
            <ul class="pv-list">
                <li>Data permohonan dan dokumen disimpan sesuai ketentuan UU KIP</li>
                <li>Retensi minimum mengikuti peraturan internal perusahaan</li>
                <li>Dihapus permanen jika pengguna meminta penghapusan akun</li>
                <li>Dokumen PDF tidak disimpan lebih lama dari yang diperlukan untuk proses permohonan</li>
            </ul>
        </article>

        {{-- 7 --}}
        <article class="pv-sec">
            <h2><span>7</span> Perubahan Kebijakan Privasi</h2>
            <p>Kami dapat memperbarui kebijakan ini dari waktu ke waktu.</p>
            <p>Perubahan akan diumumkan melalui halaman resmi ini.</p>
        </article>

        {{-- 8 --}}
        <article class="pv-sec">
            <h2><span>8</span> Kontak Kami</h2>
            <p>Jika Anda memiliki pertanyaan mengenai kebijakan privasi ini:</p>
            <div class="pv-contact">
                <a href="mailto:it@ptpema.com"><i class="fi fi-rs-envelope"></i><div><small>Email</small>it@ptpema.com</div></a>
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
    .pv-updated strong { color: #334155; font-weight: 600; }

    .pv-sec { padding: 1.5rem 1.6rem; margin-bottom: 1rem; border-radius: 1.1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    @media (min-width: 640px) { .pv-sec { padding: 1.7rem 2rem; } }
    .pv-sec h2 { display: flex; align-items: center; gap: .75rem; margin-bottom: .8rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; color: #0f172a; }
    .pv-sec h2 span { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: grid; place-items: center; background: #eef4fc; color: #0A6AC9; font-size: .88rem; font-weight: 800; }
    .pv-sec h3 { margin: 1.4rem 0 .6rem; padding-top: 1.1rem; border-top: 1px solid #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 700; color: #042c57; }
    .pv-sec h2 + h3 { margin-top: .4rem; padding-top: 0; border-top: 0; }
    .pv-sec p { font-size: .93rem; line-height: 1.8; color: #475569; }
    .pv-sec p + p { margin-top: .5rem; }
    .pv-sec .pv-lead { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: .5rem; }
    .pv-sec .pv-label { margin-top: 1rem; font-size: .9rem; font-weight: 600; color: #1e293b; }

    .pv-list { display: flex; flex-direction: column; gap: .45rem; margin: .6rem 0 .4rem; }
    .pv-list li { position: relative; padding-left: 1.6rem; font-size: .92rem; line-height: 1.7; color: #475569; }
    .pv-list li::before { content: ''; position: absolute; left: .2rem; top: .62rem; width: 7px; height: 7px; border-radius: 50%; background: #d4a73a; box-shadow: 0 0 0 3px rgba(212,167,58,.18); }
    .pv-list + p { margin-top: .6rem; }

    .pv-contact { display: grid; gap: .7rem; margin-top: 1rem; }
    @media (min-width: 640px) { .pv-contact { grid-template-columns: 1fr 1fr; } }
    .pv-contact > * { display: flex; align-items: flex-start; gap: .75rem; padding: .9rem 1rem; border-radius: .9rem; background: #f8fafc; border: 1px solid #eef0f3; font-size: .9rem; line-height: 1.55; color: #0f172a; }
    .pv-contact a { transition: border-color .25s, background-color .25s; }
    .pv-contact a:hover { border-color: #bcd4ef; background: #f3f8fe; }
    .pv-contact i { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: grid !important; place-items: center; background: #fff; border: 1px solid #e8edf3; color: #0A6AC9; font-size: 14px; }
    .pv-contact small { display: block; font-size: .7rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
</style>
@endpush
@endsection
