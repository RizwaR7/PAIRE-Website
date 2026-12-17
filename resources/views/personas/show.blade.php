@extends('layouts.dashboard')

@section('header', __('persona.detail'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header Card --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-2xl font-bold pa-text">{{ $persona->name }}</h2>
                <p class="text-sm pa-muted mt-1">{{ $persona->description }}</p>
                @if (!empty($translated))
                    <p class="text-[11px] pa-muted mt-1 italic">{{ app()->getLocale() === 'en' ? 'Automatically translated for display. The persona itself is unchanged.' : 'Diterjemahkan otomatis untuk tampilan. Persona aslinya tidak berubah.' }}</p>
                @endif
                @if (!empty($persona->domain))
                    <span class="inline-block mt-2 text-[11px] font-semibold px-2 py-0.5 rounded-full border pa-border pa-muted">{{ __('domains.labels.' . $persona->domain) }}</span>
                @endif
            </div>
            <div class="flex gap-2 shrink-0">
                <a href="{{ route('sessions.index') }}?persona_id={{ $persona->id }}"
                   class="px-5 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
                    {{ __('persona.start_chat') }}
                </a>
                <a href="{{ route('personas.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                    {{ __('persona.back') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Identity --}}
    @if(!empty($personaData['identity']))
        <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-4">{{ __('persona.section_identity') }}</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('persona.label_name') }}</dt>
                    <dd class="pa-text">{{ $personaData['identity']['name'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('persona.label_age') }}</dt>
                    <dd class="pa-text">{{ $personaData['identity']['age'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('persona.label_gender') }}</dt>
                    <dd class="pa-text">{{ $personaData['identity']['gender'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('persona.label_occupation') }}</dt>
                    <dd class="pa-text">{{ $personaData['identity']['occupation'] ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    @endif

    {{-- Background --}}
    @if(!empty($personaData['background']['experience']))
        <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-3">{{ __('persona.section_background') }}</h3>
            <p class="text-sm pa-muted leading-relaxed whitespace-pre-wrap">{{ $personaData['background']['experience'] }}</p>
        </div>
    @endif

    {{-- Story --}}
    @if(!empty($personaData['story']))
        <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-3">{{ __('persona.section_story') }}</h3>
            <p class="text-sm pa-muted leading-relaxed whitespace-pre-wrap">{{ $personaData['story'] }}</p>
        </div>
    @endif

    {{-- List Sections --}}
    @foreach([
        'goals' => 'section_goals',
        'beliefs' => 'section_beliefs',
        'expertise' => 'section_expertise',
        'pain_points' => 'section_pain_points',
        'personality' => 'section_personality',
        'behavior_rules' => 'section_behavior_rules',
    ] as $key => $labelKey)
        @if(!empty($personaData[$key]) && is_array($personaData[$key]))
            <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
                <h3 class="font-bold pa-text mb-3">{{ __('persona.' . $labelKey) }}</h3>
                <ul class="list-disc pl-5 space-y-1.5 text-sm pa-muted">
                    @foreach($personaData[$key] as $v)
                        <li>{{ $v }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endforeach

    {{-- Stakeholder --}}
    @if(!empty($personaData['stakeholder']))
        <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-3">{{ __('persona.section_stakeholder') }}</h3>
            <dl class="space-y-3 text-sm">
                @foreach($personaData['stakeholder'] as $k => $v)
                    <div>
                        <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ str_replace('_', ' ', $k) }}</dt>
                        @if(is_array($v))
                            <dd>
                                <ul class="list-disc pl-5 space-y-1 pa-text">
                                    @foreach($v as $item)<li>{{ $item }}</li>@endforeach
                                </ul>
                            </dd>
                        @else
                            <dd class="pa-text whitespace-pre-wrap">{{ $v }}</dd>
                        @endif
                    </div>
                @endforeach
            </dl>
        </div>
    @endif

    {{-- Communication Style --}}
    @if(!empty($personaData['communication_style']))
        <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
            <h3 class="font-bold pa-text mb-3">{{ __('persona.section_communication_style') }}</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                @foreach($personaData['communication_style'] as $k => $v)
                    <div>
                        <dt class="text-xs font-semibold pa-muted uppercase tracking-wider">{{ str_replace('_', ' ', $k) }}</dt>
                        <dd class="pa-text">{{ $v }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @endif

</div>
@endsection