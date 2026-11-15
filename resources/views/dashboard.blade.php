@extends('layouts.dashboard')

@section('header', 'Overview')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Banner --}}
    <div class="bg-gradient-to-r from-navy-800 to-navy-600 rounded-2xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="relative z-10">
            <h2 class="text-2xl sm:text-3xl font-display font-bold mb-2">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-navy-100 max-w-2xl">
                Selamat datang di PAIRE Dashboard. Dari sini Anda bisa memulai sesi wawancara baru dengan persona agent, mengelola user story, dan melihat hasil analisis.
            </p>
        </div>
    </div>

    {{-- Menu Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <a href="{{ route('sessions.index') }}" class="group pa-surface rounded-2xl p-6 border pa-border shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <h3 class="text-lg font-bold pa-text mb-2">Chat Session</h3>
            <p class="text-sm pa-muted">Mulai wawancara baru atau lanjutkan sesi dengan persona agent (T1/T2/T3).</p>
        </a>

        <a href="{{ route('userstory.index') }}" class="group pa-surface rounded-2xl p-6 border pa-border shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400 mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h3 class="text-lg font-bold pa-text mb-2">User Story Generator</h3>
            <p class="text-sm pa-muted">Ekstrak hasil wawancara menjadi user story yang terstruktur dan siap pakai.</p>
        </a>

        <a href="{{ route('personas.index') }}" class="group pa-surface rounded-2xl p-6 border pa-border shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <h3 class="text-lg font-bold pa-text mb-2">Persona Agent</h3>
            <p class="text-sm pa-muted">Lihat daftar persona agent yang tersedia dan pahami karakteristiknya.</p>
        </a>
    </div>

    {{-- Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-4">Apa itu PAIRE?</h3>
            <p class="text-sm pa-muted leading-relaxed">
                PAIRE (Persona Agent for Inclusive Requirements Engineering) membantu Anda menggali kebutuhan sistem melalui simulasi wawancara dengan AI. Semua jawaban persona didasarkan pada data riil (RAG) dan dimoderasi untuk memastikan kualitas.
            </p>
        </div>
        <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-4">Butuh Bantuan?</h3>
            <p class="text-sm pa-muted mb-4">
                Jika Anda baru pertama kali menggunakan PAIRE, silakan baca panduan singkat cara memulai wawancara.
            </p>
            <a href="#" class="text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white hover:underline transition-colors">
                Baca Panduan &rarr;
            </a>
        </div>
    </div>

</div>
@endsection