@extends('layouts.admin')

@section('title', __('admin.chat.detail_title') . ' — PAIRE')
@section('page-title', __('admin.chat.detail_title'))

@section('content')
    <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg flex flex-col h-[80vh]">

        {{-- Header Info --}}
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-navy-900">{{ $session->title ?? __('admin.chat.no_title') }}</h2>
                <p class="text-sm text-gray-500">
                    {{ __('admin.chat.detail_subtitle', ['persona' => $session->persona_id, 'user' => $user->name ?? 'Unknown', 'topology' => strtoupper($session->topology)]) }}
                </p>
            </div>
            <a href="{{ route('admin.chat.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-100 transition">{{ __('admin.chat.back') }}</a>
        </div>

        {{-- Area Chat (Read-Only) --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50">
            @forelse($messages as $msg)
                @if($msg->role === 'user')
                    <div class="flex justify-end">
                        <div class="max-w-[75%] bg-navy-700 text-white rounded-2xl rounded-tr-sm px-5 py-3 shadow-md">
                            <p class="whitespace-pre-wrap text-sm leading-relaxed">{{ $msg->message }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex justify-start">
                        <div class="max-w-[75%] bg-white border border-gray-200 rounded-2xl rounded-tl-sm px-5 py-3 shadow-sm">
                            <p class="whitespace-pre-wrap text-sm leading-relaxed text-gray-800">{{ $msg->message }}</p>
                        </div>
                    </div>
                @endif
            @empty
                <p class="text-center text-gray-500 py-10">{{ __('admin.chat.no_messages') }}</p>
            @endforelse
        </div>

        {{-- Info Read-Only --}}
        <div class="p-4 border-t border-gray-200 text-center text-xs text-gray-500">
            {{ __('admin.chat.read_only_note') }}
        </div>
    </div>
@endsection