@extends('layouts.ugm')

@section('title', 'Katalog Pendaftaran Terbuka (OPREC) KKN UGM - KKNHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Hero Banner dengan Background Gedung Pusat/Balairung UGM -->
    <div class="relative overflow-hidden rounded-2xl shadow-xl border border-slate-300 bg-[#083d62]">
        <!-- Foto Gedung Balairung UGM (https://share.google/XHU7sZYuljYj1pgkH) -->
        <img src="/images/balairung-ugm.jpg" alt="Gedung Pusat Balairung Universitas Gadjah Mada" class="absolute inset-0 w-full h-full object-cover object-center opacity-60">
        
        <!-- Gradient Overlay Presisi untuk Keterbacaan Teks -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#083d62] via-[#083d62]/85 to-[#083d62]/40"></div>

        <div class="relative z-10 p-8 sm:p-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="space-y-3 max-w-2xl text-white">
                <span class="inline-block text-[11px] font-heading font-bold tracking-widest uppercase text-amber-300 bg-black/30 px-3 py-1 rounded-full border border-white/20 backdrop-blur-sm">
                    PUSAT INFORMASI TERINTEGRASI KKN UGM
                </span>
                <h1 class="text-3xl sm:text-4xl font-heading font-extrabold tracking-tight leading-tight text-white drop-shadow-md">
                    Katalog Pendaftaran Terbuka (OPREC) Tim KKN
                </h1>
                <p class="text-slate-100 text-sm font-sans leading-relaxed max-w-xl drop-shadow-sm">
                    Eksplorasi posisi divisi tim KKN, persyaratan kualifikasi, kuota real-time, dan ajukan lamaran resmi Anda menggunakan akun email resmi @ugm.ac.id.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a href="#panduan" class="px-5 py-3 bg-white/15 hover:bg-white/25 text-white font-heading font-bold text-xs rounded-xl shadow-md transition whitespace-nowrap border border-white/30 backdrop-blur-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    Baca Panduan OPREC
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.catalogs.index') }}" class="px-5 py-3 bg-amber-400 hover:bg-amber-300 text-slate-900 font-heading font-bold text-xs rounded-xl shadow-lg transition whitespace-nowrap border border-amber-200 text-center">
                            Panel Moderasi Admin
                        </a>
                    @elseif(auth()->user()->isPic())
                        <a href="{{ route('pic.dashboard') }}" class="px-5 py-3 bg-sky-400 hover:bg-sky-300 text-slate-900 font-heading font-bold text-xs rounded-xl shadow-lg transition whitespace-nowrap border border-sky-200 text-center">
                            Kelola OPREC Tim PIC
                        </a>
                    @else
                        <a href="{{ route('applications.history') }}" class="px-5 py-3 bg-white hover:bg-slate-100 text-[#083d62] font-heading font-bold text-xs rounded-xl shadow-lg transition whitespace-nowrap border border-white/60 text-center">
                            Cek Status Lamaran Anda
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-5 py-3 bg-white hover:bg-slate-100 text-[#083d62] font-heading font-bold text-xs rounded-xl shadow-lg transition whitespace-nowrap border border-white/60 text-center">
                        Masuk Akun UGM
                    </a>
                @endauth
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search & Filter Bar dengan Contoh Daerah Terkenal KKN UGM -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3.5">
        <form action="{{ route('catalog.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-6">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari judul OPREC, tema, nama tim, atau kualifikasi..." class="w-full text-sm font-sans border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#083d62]">
            </div>
            <div class="md:col-span-4">
                <input type="text" name="location" value="{{ $location ?? '' }}" placeholder="Filter lokasi (misal: Sleman, Karimunjawa, Raja Ampat)..." class="w-full text-sm font-sans border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#083d62]">
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="w-full py-2.5 bg-[#083d62] hover:bg-[#052942] text-white rounded-xl text-xs font-heading font-bold tracking-wide transition shadow-sm">
                    Cari Tim
                </button>
                @if($search || $location)
                    <a href="{{ route('catalog.index') }}" class="px-3.5 py-2.5 border border-slate-300 rounded-xl text-xs font-heading font-semibold text-slate-700 hover:bg-slate-100 flex items-center justify-center transition" title="Reset Filter">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Contoh Pilihan Lokasi Populer KKN UGM -->
        <div class="flex items-center gap-2 pt-3 border-t border-slate-100 flex-wrap text-xs">
            <span class="font-heading font-bold text-slate-500 mr-1 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pilihan Daerah Terkenal:
            </span>
            <a href="{{ route('catalog.index') }}" class="px-2.5 py-1 rounded-lg border {{ empty($location) ? 'bg-[#083d62] text-white border-[#083d62] font-semibold' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }} transition">
                Semua
            </a>
            @foreach(['Sleman', 'Bantul', 'Kulon Progo', 'Karimunjawa', 'Raja Ampat', 'Lombok', 'Labuan Bajo', 'Dieng', 'Wakatobi'] as $loc)
                <a href="{{ route('catalog.index', ['location' => $loc]) }}" class="px-2.5 py-1 rounded-lg border {{ (isset($location) && strcasecmp($location, $loc) === 0) ? 'bg-[#083d62] text-white border-[#083d62] font-semibold' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }} transition">
                    {{ $loc }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Section List OPREC: Card Grid 2-Kolom Sesuai PRD Section 4.3 -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-heading font-bold text-slate-900">
                Daftar Rekrutmen Aktif ({{ $catalogs->total() }})
            </h2>
            <span class="text-xs font-sans text-slate-500">
                Katalog resmi terverifikasi dan belum melewati batas waktu
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($catalogs as $catalog)
                <div class="bg-white border border-slate-200 hover:border-[#083d62]/50 rounded-2xl p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <!-- Lokasi Pengabdian -->
                        <div class="flex items-center pb-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-heading font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 max-w-full">
                                <svg class="w-3.5 h-3.5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="truncate">Lokasi: {{ $catalog->team->target_location }}</span>
                            </span>
                        </div>

                        <!-- Judul Katalog & Nama Tim -->
                        <div>
                            <h3 class="text-lg font-heading font-bold text-slate-900 leading-snug hover:text-[#083d62] transition">
                                <a href="{{ route('catalog.show', $catalog->id) }}">{{ $catalog->title }}</a>
                            </h3>
                            <div class="text-xs font-sans font-semibold text-[#083d62] mt-1">
                                {{ $catalog->team->name }}
                            </div>
                        </div>

                        <!-- Batas Waktu Pendaftaran (Seragam di Bawah Judul) -->
                        <div class="flex items-center pt-0.5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-heading font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg">
                                <svg class="w-3.5 h-3.5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>Batas: {{ $catalog->deadline->format('d M Y') }}</span>
                            </span>
                        </div>

                        @if($catalog->description)
                            <p class="text-xs font-sans text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $catalog->description }}
                            </p>
                        @endif

                        <!-- Divisi dan Kuota Ringkas -->
                        <div class="pt-2">
                            <span class="text-[11px] font-heading font-semibold uppercase tracking-wider text-slate-500 block mb-1.5">
                                Divisi yang Dibutuhkan:
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($catalog->divisions as $div)
                                    <span class="text-xs font-sans bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg text-slate-700 flex items-center gap-1.5">
                                        <span>{{ $div->name }}</span>
                                        <span class="text-[10px] font-heading bg-slate-200 text-slate-800 font-bold px-1.5 py-0.2 rounded-full">
                                            {{ $div->quota }}
                                        </span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="text-xs font-sans text-slate-500">
                            Total Kuota: <span class="font-heading font-bold text-slate-800">{{ $catalog->divisions->sum('quota') }} Mahasiswa</span>
                        </div>
                        <a href="{{ route('catalog.show', $catalog->id) }}" class="px-4 py-2 bg-[#0c365b] hover:bg-[#08253f] text-white rounded-xl text-xs font-heading font-bold transition shadow-sm">
                            Lihat Detail dan Daftar
                        </a>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center space-y-3">
                    <h3 class="font-heading font-bold text-slate-800 text-base">
                        Belum ada katalog OPREC yang sesuai kriteria pencarian
                    </h3>
                    <p class="text-xs font-sans text-slate-500 max-w-sm mx-auto">
                        Silakan sesuaikan kata kunci pencarian Anda atau periksa kembali secara berkala saat tim KKN mempublikasikan rekrutmen baru.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $catalogs->links() }}
        </div>
    </div>

    <!-- Bagian Panduan Rekrutmen Terbuka KKN-PPM UGM -->
    <div id="panduan" class="scroll-mt-28 bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm space-y-8">
        <div class="border-b border-slate-200 pb-5">
            <span class="inline-block text-[10px] font-heading font-bold tracking-widest uppercase text-[#083d62] bg-[#083d62]/10 px-3 py-1 rounded-full border border-[#083d62]/20 mb-2">
                STANDAR OPERASIONAL PROSEDUR (SOP) RESMI
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 tracking-tight">
                Panduan Rekrutmen Terbuka (OPREC) KKN-PPM UGM
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm font-sans mt-2 leading-relaxed">
                Panduan alur terpadu bagi mahasiswa calon peserta dan koordinator mahasiswa (PIC) tim KKN untuk mengikuti tahapan rekrutmen secara transparan, adil, dan akuntabel.
            </p>
        </div>

        <!-- 4 Langkah Alur Mahasiswa Pelamar -->
        <div class="space-y-4">
            <h3 class="text-sm font-heading font-bold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#083d62]"></span>
                Alur Pendaftaran Mahasiswa Calon Peserta KKN
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Langkah 1 -->
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2 hover:bg-slate-50 transition">
                    <div class="w-8 h-8 rounded-lg bg-[#083d62] text-white font-heading font-bold text-xs flex items-center justify-center shadow-sm">
                        01
                    </div>
                    <h4 class="font-heading font-bold text-slate-900 text-xs sm:text-sm">
                        Otentikasi Akun Resmi
                    </h4>
                    <p class="text-slate-600 text-[11px] leading-relaxed font-sans">
                        Masuk ke portal KKNHub menggunakan email resmi UGM (<span class="font-semibold text-slate-700">@mail.ugm.ac.id</span>). Data NIM, fakultas, dan jurusan akan tersinkronisasi otomatis.
                    </p>
                </div>

                <!-- Langkah 2 -->
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2 hover:bg-slate-50 transition">
                    <div class="w-8 h-8 rounded-lg bg-[#083d62] text-white font-heading font-bold text-xs flex items-center justify-center shadow-sm">
                        02
                    </div>
                    <h4 class="font-heading font-bold text-slate-900 text-xs sm:text-sm">
                        Pilih Tim & Divisi
                    </h4>
                    <p class="text-slate-600 text-[11px] leading-relaxed font-sans">
                        Telusuri katalog OPREC aktif, periksa target lokasi pengabdian, deskripsi tugas, persyaratan kualifikasi divisi, dan sisa kuota yang tersedia secara real-time.
                    </p>
                </div>

                <!-- Langkah 3 -->
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2 hover:bg-slate-50 transition">
                    <div class="w-8 h-8 rounded-lg bg-[#083d62] text-white font-heading font-bold text-xs flex items-center justify-center shadow-sm">
                        03
                    </div>
                    <h4 class="font-heading font-bold text-slate-900 text-xs sm:text-sm">
                        Unggah Berkas PDF
                    </h4>
                    <p class="text-slate-600 text-[11px] leading-relaxed font-sans">
                        Unggah Curriculum Vitae (CV) wajib berformat PDF (maks. 5 MB) dan portofolio opsional (maks. 10 MB). Seluruh berkas disimpan terenkripsi dan terlindungi.
                    </p>
                </div>

                <!-- Langkah 4 -->
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2 hover:bg-slate-50 transition">
                    <div class="w-8 h-8 rounded-lg bg-emerald-700 text-white font-heading font-bold text-xs flex items-center justify-center shadow-sm">
                        04
                    </div>
                    <h4 class="font-heading font-bold text-slate-900 text-xs sm:text-sm">
                        Seleksi & Auto-Cancel
                    </h4>
                    <p class="text-slate-600 text-[11px] leading-relaxed font-sans">
                        Pantau status di menu <span class="font-semibold text-slate-700">Riwayat Lamaran</span>. Begitu diterima di satu tim KKN, seluruh lamaran pending di tim lain otomatis dibatalkan sistem.
                    </p>
                </div>
            </div>
        </div>

        <!-- Panduan Khusus PIC & Kebijakan Kuota -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <!-- Box PIC -->
            <div class="p-5 rounded-xl border border-sky-100 bg-sky-50/50 space-y-3">
                <h4 class="font-heading font-bold text-[#083d62] text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#083d62]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Panduan Bagi Koordinator Mahasiswa (PIC Tim KKN)
                </h4>
                <ul class="text-[11px] text-slate-700 font-sans space-y-2 list-disc list-inside leading-relaxed">
                    <li><strong class="font-semibold">Registrasi PIC Bebas Daerah:</strong> Mahasiswa dapat mendaftar menjadi PIC untuk daerah manapun melalui formulir <a href="{{ route('pic.register') }}" class="text-[#083d62] underline font-semibold">Daftar Menjadi PIC KKN</a>.</li>
                    <li><strong class="font-semibold">Verifikasi Admin:</strong> Admin DPKM UGM akan memverifikasi profil tim dan mengaktifkan akun menjadi PIC resmi.</li>
                    <li><strong class="font-semibold">Publikasi OPREC:</strong> Susun katalog OPREC, tentukan divisi serta alokasi kuota, lalu ajukan hingga disetujui berstatus <em>Published</em>.</li>
                    <li><strong class="font-semibold">Seleksi Berkas Transparan:</strong> Tinjau dan unduh berkas CV pelamar secara privat serta terima kandidat terbaik sesuai kuota.</li>
                </ul>
            </div>

            <!-- Box Kebijakan & Aturan Kuota -->
            <div class="p-5 rounded-xl border border-amber-100 bg-amber-50/50 space-y-3">
                <h4 class="font-heading font-bold text-amber-900 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    Kebijakan Sistem & Perlindungan Kuota
                </h4>
                <ul class="text-[11px] text-slate-700 font-sans space-y-2 list-disc list-inside leading-relaxed">
                    <li><strong class="font-semibold">Pencegahan Over-Quota:</strong> Sistem menggunakan kunci transaksi atomik basis data, menjamin tidak ada divisi yang dapat menerima pelamar melebihi kuota resmi.</li>
                    <li><strong class="font-semibold">Kerahasiaan Berkas Pribadi:</strong> Berkas CV dan dokumen pelamar hanya dapat dilihat oleh pelamar sendiri dan PIC tim terkait.</li>
                    <li><strong class="font-semibold">Aturan Satu Penerimaan:</strong> Mahasiswa hanya dapat diterima di 1 (satu) tim KKN. Sistem akan membebaskan slot di tim lain untuk memberi kesempatan merata bagi mahasiswa lain.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
