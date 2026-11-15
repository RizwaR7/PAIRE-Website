@extends('layouts.landing')

@section('content')

@php
    $chatUrl = auth()->check() ? route('sessions.index') : route('login');
@endphp

{{-- ═════════ 1. HERO ═════════ --}}
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pa-bg">
    @include('partials.network-wave')

    {{-- Menyatu mulus ke section berikutnya --}}
    <div class="absolute inset-x-0 bottom-0 h-40 pointer-events-none"
         style="background: linear-gradient(to bottom, transparent, var(--page-bg));"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 text-center pt-28 pb-[24vh]">
        <span class="inline-block py-1.5 px-4 rounded-full text-xs font-bold tracking-widest uppercase mb-8 border pa-border pa-surface pa-accent shadow-sm animate-fade-in-up">
            Next-Gen Interview Engine
        </span>

        <h1 class="font-display font-extrabold text-4xl sm:text-5xl md:text-7xl leading-[1.1] mb-6 pa-text animate-fade-in-up">
            Wawancara Cerdas.<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-navy-600 to-blue-500 dark:from-navy-300 dark:to-blue-400">
                User Story Otomatis.
            </span>
        </h1>

        <p class="text-base md:text-xl pa-muted mb-10 max-w-2xl mx-auto font-medium animate-fade-in-up" style="animation-delay:.1s;">
            PAIRE mensimulasikan wawancara mendalam dengan persona agent AI, mengekstrak kebutuhan secara otomatis, dan menghasilkan user story siap pakai.
        </p>

        <div class="animate-fade-in-up flex flex-col sm:flex-row items-center justify-center gap-4" style="animation-delay:.2s;">
            <a href="{{ $chatUrl }}"
               class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-navy-700 hover:bg-navy-800 text-white dark:bg-white dark:text-navy-900 dark:hover:bg-gray-100 font-bold text-lg shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
                Start Chat
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="#about"
               class="inline-flex items-center gap-2 px-6 py-4 rounded-xl border pa-border pa-surface pa-text font-semibold hover:opacity-80 transition-opacity">
                Pelajari Lebih Lanjut
            </a>
        </div>

        @guest
            <p class="mt-6 text-sm pa-muted animate-fade-in-up" style="animation-delay:.3s;">
                Chat dan User Story Generator dapat digunakan setelah
                <a href="{{ route('login') }}" class="font-semibold pa-accent underline underline-offset-2">login</a>
                atau
                <a href="{{ route('register') }}" class="font-semibold pa-accent underline underline-offset-2">registrasi</a>.
            </p>
        @endguest
    </div>
</section>

{{-- ═════════ 2. ABOUT US (gambar kiri 60 : teks kanan 40) ═════════ --}}
<section id="about" class="py-20 lg:py-28 pa-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

            <div class="w-full lg:w-[60%] relative">
                {{-- Ganti blok placeholder ini dengan:
                     <img src="{{ asset('images/about.png') }}" alt="About PAIRE" class="w-full h-full object-cover"> --}}
                <div class="aspect-video rounded-2xl pa-surface border pa-border shadow-2xl overflow-hidden flex items-center justify-center">
                    <div class="text-center pa-muted">
                        <svg class="w-14 h-14 mx-auto mb-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="font-mono text-sm">[ Gambar Ilustrasi About Us ]</span>
                    </div>
                </div>
                <div class="absolute -top-5 -left-5 w-28 h-28 rounded-2xl bg-navy-200/60 dark:bg-navy-800/60 -z-10"></div>
            </div>

            <div class="w-full lg:w-[40%]">
                <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">About PAIRE</h2>
                <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-6 leading-tight">
                    Menjembatani Kebutuhan Manusia dan Solusi Teknologi.
                </h3>
                <p class="pa-muted mb-4 leading-relaxed">
                    PAIRE (Persona Agent for Inclusive Requirements Engineering) dikembangkan untuk mengatasi masalah klasik dalam rekayasa perangkat lunak: kesenjangan komunikasi antara stakeholder dan pengembang.
                </p>
                <p class="pa-muted mb-6 leading-relaxed">
                    Dengan mensimulasikan wawancara yang realistis, PAIRE menggali kebutuhan pengguna sedalam mungkin, mengklasifikasikannya, lalu merumuskannya menjadi user story terstruktur lengkap dengan acceptance criteria.
                </p>

                <div class="grid grid-cols-3 gap-4 pt-2">
                    @foreach ([['AI','Persona Agent'],['RAG','Berbasis data riil'],['Auto','User Story']] as [$big, $small])
                        <div class="rounded-xl pa-surface border pa-border p-3 text-center">
                            <div class="text-xl font-display font-bold pa-accent">{{ $big }}</div>
                            <div class="text-xs pa-muted mt-0.5">{{ $small }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ 3. PERSONA AGENT (selalu putih; gambar kanan 60 : teks kiri 40) ═════════ --}}
<section id="persona" class="pa-white pa-light py-20 lg:py-28 border-y pa-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row-reverse items-center gap-12 lg:gap-16">

            <div class="w-full lg:w-[60%] relative">
                {{-- Ganti dengan <img src="{{ asset('images/persona.png') }}" ...> --}}
                <div class="aspect-video rounded-2xl pa-surface border pa-border shadow-2xl overflow-hidden flex items-center justify-center">
                    <div class="text-center pa-muted">
                        <svg class="w-14 h-14 mx-auto mb-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="font-mono text-sm">[ Gambar Persona Agent ]</span>
                    </div>
                </div>
                <div class="absolute -bottom-5 -right-5 w-28 h-28 rounded-2xl bg-navy-200/60 -z-10"></div>
            </div>

            <div class="w-full lg:w-[40%]">
                <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">Persona Agent</h2>
                <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-6 leading-tight">
                    Berwawancara layaknya Manusia Nyata.
                </h3>
                <p class="pa-muted mb-6 leading-relaxed">
                    Setiap persona agent memiliki latar belakang, profesi, dan kepribadian yang unik. Mereka dibangun dari data riil seperti transkrip wawancara sebelumnya, sehingga jawabannya kontekstual dan akurat.
                </p>

                <ul class="space-y-4">
                    @foreach ([
                        ['RAG-Grounded', 'Jawaban bersumber dari dokumen riil, bukan karangan model.'],
                        ['Moderator AI', 'Memfilter jawaban yang tidak relevan atau menyimpang.'],
                        ['Kepribadian Konsisten', 'Gaya bicara dan sudut pandang persona tetap terjaga sepanjang sesi.'],
                    ] as [$title, $desc])
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 pa-accent shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="font-semibold pa-text">{{ $title }}</p>
                                <p class="text-sm pa-muted">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ 4. HOW WE WORK (alur vertikal) ═════════ --}}
<section id="how-we-work" class="py-20 lg:py-28 pa-bg">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">Proses</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-4">Bagaimana PAIRE Bekerja?</h3>
            <p class="pa-muted">Empat langkah sederhana dari wawancara hingga user story.</p>
        </div>

        <div class="relative">
            {{-- Garis alur vertikal --}}
            <div class="absolute left-[19px] top-2 bottom-2 w-0.5 bg-gradient-to-b from-navy-600 via-navy-400 to-navy-200 dark:from-navy-300 dark:via-navy-500 dark:to-navy-800"></div>

            @foreach ([
                ['Pilih Persona Agent', 'Pilih persona yang paling sesuai dengan target pengguna sistem yang ingin Anda bangun.'],
                ['Lakukan Wawancara', 'Mulai sesi chat dan ajukan pertanyaan untuk menggali kebutuhan, masalah, dan harapan pengguna.'],
                ['Moderasi & Analisis', 'Moderator AI memfilter jawaban, lalu sistem mengklasifikasikan kebutuhan dari percakapan.'],
                ['Dapatkan User Story', 'Hasil wawancara diekstrak menjadi user story terstruktur lengkap dengan acceptance criteria.'],
            ] as $i => [$title, $desc])
                <div class="relative pl-16 {{ $loop->last ? '' : 'pb-10' }}">
                    <div class="absolute left-0 top-0 w-10 h-10 rounded-full pa-surface border-2 border-navy-600 dark:border-navy-300 flex items-center justify-center font-display font-bold pa-accent shadow">
                        {{ $i + 1 }}
                    </div>
                    <div class="rounded-2xl pa-surface border pa-border p-5 shadow-sm">
                        <h4 class="text-lg font-bold pa-text mb-1">{{ $title }}</h4>
                        <p class="text-sm pa-muted leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ 5. CONTACT US (selalu putih) ═════════ --}}
@php
    // Lokasi peta: ubah teks ini kalau ingin titik yang berbeda
    $mapQuery = 'Universitas Palangka Raya, Jl. Yos Sudarso, Palangka Raya';
    $mapEmbed = 'https://maps.google.com/maps?q=' . urlencode($mapQuery) . '&z=16&output=embed';
    $mapLink  = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);

    // GANTI dengan data kontak asli
    $contacts = [
        ['Email',     'hello@paire.id',    'mailto:hello@paire.id',           'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['WhatsApp',  '+62 812-0000-0000', 'https://wa.me/6281200000000',     'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
        ['Instagram', '@paire.id',         'https://instagram.com/paire.id',  'M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207'],
    ];
@endphp

<section id="contact" class="pa-white pa-light py-20 lg:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-14">
            <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">Contact Us</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-4">Butuh Bantuan atau Ingin Bekerja Sama?</h3>
            <p class="pa-muted max-w-xl mx-auto">Tim kami siap membantu Anda.</p>
        </div>

        {{-- 3 card kontak --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            @foreach ($contacts as [$label, $value, $href, $icon])
                <a href="{{ $href }}" target="_blank" rel="noopener"
                   class="group rounded-2xl pa-surface border pa-border p-6 text-center shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-navy-100 flex items-center justify-center text-navy-700 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider pa-muted mb-1">{{ $label }}</p>
                    <p class="font-semibold pa-text break-words">{{ $value }}</p>
                </a>
            @endforeach
        </div>

        {{-- Peta (kiri) + Alamat (kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

            <div class="lg:col-span-3 rounded-2xl overflow-hidden border pa-border shadow-sm min-h-[320px] h-80 lg:h-auto">
                <iframe
                    src="{{ $mapEmbed }}"
                    title="Lokasi Universitas Palangka Raya"
                    class="w-full h-full min-h-[320px] border-0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="lg:col-span-2 rounded-2xl pa-surface border pa-border p-6 sm:p-8 flex flex-col justify-center shadow-sm">
                <div class="w-12 h-12 mb-5 rounded-xl bg-navy-100 flex items-center justify-center text-navy-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-xs font-semibold uppercase tracking-wider pa-muted mb-2">Alamat</p>
                <p class="pa-text leading-relaxed mb-6">
                    Alamat utama Universitas Palangka Raya (UPR) berada di Kampus Tunjung Nyaho, Jl. Yos Sudarso, Palangka, Kec. Jekan Raya, Kota Palangka Raya, Kalimantan Tengah 74874
                </p>
                <a href="{{ $mapLink }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 self-start px-5 py-2.5 rounded-lg bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold transition-colors shadow-sm">
                    Buka di Google Maps
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection