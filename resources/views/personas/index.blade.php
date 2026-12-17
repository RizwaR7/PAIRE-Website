@extends('layouts.dashboard')

@section('header', __('persona.page_title'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="personaGrid()" x-init="init()"
     data-personas="{{ json_encode($personasJson ?? []) }}"
     data-pending="{{ json_encode($pendingIds ?? []) }}"
     data-translate-url="{{ route('personas.translate') }}"
     data-csrf="{{ csrf_token() }}">

    {{-- Header + Search (tetap seperti mode siang) --}}
    <div class="light-zone pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold pa-text">{{ __('persona.title') }}</h2>
                <p class="text-sm pa-muted mt-1">{{ __('persona.subtitle') }}</p>
            </div>
            <div class="w-full md:w-80">
                <input type="text" x-model="search"
                       placeholder="{{ __('persona.search_placeholder') }}"
                       class="w-full px-4 py-2.5 rounded-xl text-sm
                              border border-gray-300 dark:border-navy-700
                              bg-white dark:bg-navy-950
                              text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-600
                              focus:ring-2 focus:ring-navy-500 dark:focus:ring-navy-400
                              focus:border-transparent transition">
            </div>
        </div>
    </div>

    {{-- Grid (card tetap seperti mode siang) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <template x-for="item in filteredItems" :key="item.id">
            <div class="light-zone pa-surface rounded-2xl p-5 border pa-border shadow-sm hover:shadow-md transition flex flex-col">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <h3 class="font-bold pa-text text-base" x-text="item.name"></h3>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-navy-100 text-navy-700 dark:bg-navy-800 dark:text-navy-300"
                          x-text="item.version"></span>
                </div>
                <p x-show="item.domain_label" class="mb-2">
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border pa-border pa-muted" x-text="item.domain_label"></span>
                </p>
                <p class="text-sm pa-muted line-clamp-3 flex-1"
                   x-text="item.description || '{{ __('persona.no_description') }}'"></p>
                <div class="flex items-center justify-between mt-4 pt-3 border-t pa-border">
                    <span class="text-xs font-medium"
                          :class="item.is_active ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'"
                          x-text="item.is_active ? '● {{ __('persona.active') }}' : '● {{ __('persona.inactive') }}'"></span>
                    <div class="flex gap-2">
                        <a :href="'{{ url('personas') }}/' + item.id"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold
                                  border border-gray-300 dark:border-navy-700
                                  pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                            {{ __('persona.detail') }}
                        </a>
                        <a :href="'{{ route('sessions.index') }}'"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold
                                  bg-navy-700 hover:bg-navy-800 text-white shadow transition">
                            {{ __('persona.start_chat') }}
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Empty State --}}
    <template x-if="filteredItems.length === 0">
        <div class="light-zone pa-surface rounded-2xl p-12 border pa-border shadow-sm text-center">
            <p class="text-sm pa-muted">{{ __('persona.no_data') }}</p>
        </div>
    </template>
</div>

<script>
    function personaGrid() {
        return {
            search: '',
            items: [],
            init() {
                // Ambil data dari attribute data-personas (aman, tidak lewat Blade directive)
                const root = this.$root || this.$el;
                const raw = root?.dataset?.personas || '[]';
                try {
                    this.items = JSON.parse(raw);
                } catch (e) {
                    console.error('Invalid personas JSON', e);
                    this.items = [];
                }
                this.loadTranslations(root);
            },
            /* Deskripsi yang belum diterjemahkan diambil di latar belakang; tampilan awal memakai teks asli. */
            async loadTranslations(root) {
                let pending = [];
                try { pending = JSON.parse(root.dataset.pending || '[]'); } catch (e) { pending = []; }
                if (!pending.length) return;
                try {
                    const res = await fetch(root.dataset.translateUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': root.dataset.csrf,
                        },
                        body: JSON.stringify({ ids: pending }),
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const map = data.descriptions || {};
                    this.items = this.items.map(it => map[it.id] ? { ...it, description: map[it.id] } : it);
                } catch (e) {
                    console.warn('Terjemahan deskripsi persona gagal', e);
                }
            },
            get filteredItems() {
                const q = this.search.trim().toLowerCase();
                if (!q) return this.items;
                return this.items.filter(it =>
                    (it.name || '').toLowerCase().includes(q) ||
                    (it.description || '').toLowerCase().includes(q)
                );
            }
        };
    }
</script>
@endsection