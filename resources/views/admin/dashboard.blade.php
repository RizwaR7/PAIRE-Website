@extends('layouts.admin')

@section('title', __('admin.dashboard.title') . ' — PAIRE')
@section('page-title', __('admin.dashboard.title'))

@section('content')
    {{-- ═════════════ 6 KARTU STATISTIK ═════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        {{-- Total User --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_users') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">{{ number_format($totalUsers) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Chat Session --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_sessions') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">{{ number_format($totalSessions) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total User Story --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_user_stories') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">{{ number_format($totalUserStories) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Token --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_tokens') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">{{ number_format($totalTokens) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Cost --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_cost') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">${{ number_format($totalCost, 4) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Persona --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.dashboard.total_personas') }}</p>
                    <p class="text-3xl font-bold text-navy-900 mt-1">{{ number_format($totalPersonas) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center text-pink-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ═════════════ 2 PANEL INFORMASI TAMBAHAN ═════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Panel Aktivitas Terbaru --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-navy-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ __('admin.dashboard.activity_title') }}
            </h3>
            <div class="space-y-3">
                @forelse($recentSessions as $session)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-navy-900 truncate">{{ $session->title ?? __('admin.dashboard.no_title') }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $session->user_name }} • {{ \Carbon\Carbon::parse($session->created_at)->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('admin.chat.index') }}" class="text-xs font-medium text-blue-600 hover:underline">{{ __('admin.dashboard.view') }}</a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">{{ __('admin.dashboard.empty_activity') }}</p>
                @endforelse
            </div>
        </div>

        {{-- Panel Top Users --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-navy-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                {{ __('admin.dashboard.top_users') }}
            </h3>
            <div class="space-y-3">
                @forelse($topUsers as $user)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-navy-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-navy-900 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-navy-700 whitespace-nowrap">{{ $user->session_count }} {{ __('admin.dashboard.sessions') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">{{ __('admin.dashboard.empty_users') }}</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection