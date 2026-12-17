@extends('layouts.admin')

@section('title', __('admin.persona_management.title') . ' — PAIRE')
@section('page-title', __('admin.persona_management.title'))

@section('content')
    <div x-data="adminPersonaGrid()">

        {{-- Toolbar: Search + Create --}}
        <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.persona_management.search_label') }}</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.persona_management.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm focus:ring-2 focus:ring-navy-500">
                </div>
                <button @click="openCreate()"
                        class="w-full md:w-auto px-5 py-2.5 rounded-xl bg-navy-600 hover:bg-navy-700 text-white text-sm font-semibold shadow transition">
                    + {{ __('admin.persona_management.create') }}
                </button>
            </div>
        </div>

        {{-- Grid Card --}}
        <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6">
                <template x-if="isLoading">
                    <p class="text-center py-8 text-gray-500">{{ __('admin.persona_management.loading') }}</p>
                </template>
                <template x-if="!isLoading && items.length === 0">
                    <p class="text-center py-8 text-gray-500">{{ __('admin.persona_management.empty') }}</p>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="item in items" :key="item.id">
                        <div class="border border-gray-200 dark:border-navy-800 rounded-2xl p-4 bg-gray-50 dark:bg-navy-950/50 hover:shadow-md transition flex flex-col">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <h3 class="font-bold text-navy-900 dark:text-white text-base" x-text="item.name"></h3>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-navy-100 text-navy-700 dark:bg-navy-800 dark:text-navy-300" x-text="item.version"></span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 flex-1" x-text="item.description || T.no_description"></p>

                            {{-- Domain persona: admin bisa mengubahnya langsung --}}
                            <div class="mt-3">
                                <label class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">{{ __('domains.persona_field_domain') }}</label>
                                <select @change="changeDomain(item, $event)"
                                        class="w-full px-3 py-1.5 rounded-lg border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-xs">
                                    <option value="" :selected="!item.domain" disabled>{{ __('domains.persona_domain_none') }}</option>
                                    <template x-for="(label, slug) in T.domains" :key="slug">
                                        <option :value="slug" :selected="item.domain === slug" x-text="label"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-200 dark:border-navy-800">
                                <span class="text-xs font-medium"
                                      :class="item.is_active ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'"
                                      x-text="'● ' + (item.is_active ? T.active : T.inactive)"></span>
                                <div class="flex gap-1">
                                    <button @click="openDetail(item.id)" class="p-1.5 text-navy-600 hover:bg-navy-100 dark:text-navy-400 dark:hover:bg-navy-800 rounded-lg transition" :title="T.detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button @click="confirmDelete(item.id, item.name)" :disabled="!item.is_active" class="p-1.5 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/30 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed" :title="T.delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-gray-200 dark:border-navy-800 bg-gray-50 dark:bg-navy-950 flex items-center justify-between">
                <span class="text-sm text-gray-500 dark:text-gray-400"
                      x-text="T.page_info.replace(':current', currentPage).replace(':last', lastPage).replace(':total', total)"></span>
                <div class="flex gap-2">
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">{{ __('admin.persona_management.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">{{ __('admin.persona_management.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div x-data="adminPersonaDetail()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200 dark:border-navy-800" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-navy-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="title"></h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-6">
                <template x-if="isLoading"><p class="text-center text-gray-500">{{ __('admin.persona_management.detail_loading') }}</p></template>

                <template x-if="!isLoading && data">
                    <div class="space-y-5 text-sm">
                        {{-- Identity --}}
                        <template x-if="data.identity">
                            <div class="p-4 rounded-xl bg-gray-50 dark:bg-navy-950 border border-gray-200 dark:border-navy-800">
                                <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2">{{ __('admin.persona_management.section_identity') }}</h4>
                                <div class="grid grid-cols-2 gap-2 text-gray-700 dark:text-gray-300">
                                    <template x-for="(v, k) in data.identity" :key="k">
                                        <div><span class="text-xs font-semibold text-gray-500 capitalize" x-text="k.replace(/_/g, ' ')"></span><p x-text="v"></p></div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Background --}}
                        <template x-if="data.background">
                            <div>
                                <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2">{{ __('admin.persona_management.section_background') }}</h4>
                                <div class="grid grid-cols-2 gap-2 text-gray-700 dark:text-gray-300">
                                    <template x-for="(v, k) in data.background" :key="k">
                                        <div><span class="text-xs font-semibold text-gray-500 capitalize" x-text="k.replace(/_/g, ' ')"></span><p x-text="v"></p></div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Story --}}
                        <template x-if="data.story">
                            <div>
                                <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2">{{ __('admin.persona_management.section_story') }}</h4>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap" x-text="data.story"></p>
                            </div>
                        </template>

                        {{-- Daftar (goals, beliefs, dst.) --}}
                        <template x-for="(section, si) in listSections" :key="'s'+si">
                            <div x-show="data[section.key] && data[section.key].length">
                                <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2" x-text="section.label"></h4>
                                <ul class="list-disc pl-5 space-y-1 text-gray-700 dark:text-gray-300">
                                    <template x-for="(v, i) in (data[section.key] || [])" :key="i"><li x-text="v"></li></template>
                                </ul>
                            </div>
                        </template>

                        {{-- Stakeholder --}}
                        <template x-if="data.stakeholder">
                            <div class="p-4 rounded-xl bg-gray-50 dark:bg-navy-950 border border-gray-200 dark:border-navy-800 space-y-3">
                                <h4 class="font-bold text-navy-700 dark:text-navy-300">{{ __('admin.persona_management.section_stakeholder') }}</h4>
                                <template x-for="(v, k) in data.stakeholder" :key="k">
                                    <div>
                                        <span class="text-xs font-semibold text-gray-500 capitalize" x-text="k.replace(/_/g, ' ')"></span>
                                        <template x-if="Array.isArray(v)">
                                            <ul class="list-disc pl-5 space-y-1 text-gray-700 dark:text-gray-300">
                                                <template x-for="(item, i) in v" :key="i"><li x-text="item"></li></template>
                                            </ul>
                                        </template>
                                        <template x-if="!Array.isArray(v)">
                                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap" x-text="v"></p>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- Communication Style --}}
                        <template x-if="data.communication_style">
                            <div>
                                <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2">{{ __('admin.persona_management.section_communication') }}</h4>
                                <div class="grid grid-cols-3 gap-2 text-gray-700 dark:text-gray-300">
                                    <template x-for="(v, k) in data.communication_style" :key="k">
                                        <div><span class="text-xs font-semibold text-gray-500 capitalize" x-text="k.replace(/_/g, ' ')"></span><p x-text="v"></p></div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- MODAL CREATE --}}
    <div x-data="adminPersonaCreate()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200 dark:border-navy-800" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-navy-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('admin.persona_management.create_title') }}</h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('admin.persona_management.field_name') }} <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.name" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('admin.persona_management.field_description') }}</label>
                    <textarea x-model="form.description" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('admin.persona_management.field_version') }}</label>
                        <input type="text" x-model="form.version" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm">
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" x-model="form.is_active" class="rounded border-gray-300 text-navy-600">
                            {{ __('admin.persona_management.field_active') }}
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('domains.persona_field_domain') }} <span class="text-red-500">*</span></label>
                    <select x-model="form.domain" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm">
                        <option value="" disabled>{{ __('domains.persona_domain_select') }}</option>
                        <template x-for="(label, slug) in T.domains" :key="slug">
                            <option :value="slug" x-text="label"></option>
                        </template>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">{{ __('domains.persona_domain_hint') }}</p>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('admin.persona_management.field_json') }} <span class="text-red-500">*</span></label>
                        <button @click="formatJson()" type="button" class="text-xs px-2 py-1 rounded-lg border border-gray-300 dark:border-navy-700 hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('admin.persona_management.format_json') }}</button>
                    </div>
                    <textarea x-model="form.persona_json" rows="12" placeholder='{"identity": {...}, "goals": [...]}'
                              class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-xs font-mono"></textarea>
                    <p x-show="jsonError" class="text-xs text-red-500 mt-1" x-text="jsonError"></p>
                </div>
                <p x-show="errorMsg" class="text-sm text-red-600" x-text="errorMsg"></p>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-navy-800 flex justify-end gap-2">
                <button @click="close()" class="px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('admin.persona_management.cancel') }}</button>
                <button @click="submit()" :disabled="isSaving" class="px-5 py-2 rounded-xl bg-navy-600 hover:bg-navy-700 text-white text-sm font-semibold disabled:opacity-50" x-text="isSaving ? T.saving : T.save"></button>
            </div>
        </div>
    </div>

    {{-- Dialog konfirmasi & toast --}}
    @include('partials.ui-feedback')

    {{-- Teks terjemahan untuk JavaScript (tag JSON tidak diperiksa sebagai JS oleh editor) --}}
    <script type="application/json" id="persona-i18n">
    {!! json_encode([
        'no_description' => __('admin.persona_management.no_description'),
        'active'         => __('admin.persona_management.active'),
        'inactive'       => __('admin.persona_management.inactive'),
        'detail'         => __('admin.persona_management.detail'),
        'delete'         => __('admin.persona_management.delete'),
        'delete_confirm' => __('admin.persona_management.delete_confirm'),
        'delete_failed'  => __('admin.persona_management.delete_failed'),
        'page_info'      => __('admin.persona_management.page_info'),
        'detail_title'   => __('admin.persona_management.detail_title'),
        'detail_failed'  => __('admin.persona_management.detail_failed'),
        'json_invalid'   => __('admin.persona_management.json_invalid'),
        'save'           => __('admin.persona_management.save'),
        'saving'         => __('admin.persona_management.saving'),
        'save_failed'    => __('admin.persona_management.save_failed'),
        'goals'          => __('admin.persona_management.goals'),
        'beliefs'        => __('admin.persona_management.beliefs'),
        'expertise'      => __('admin.persona_management.expertise'),
        'pain_points'    => __('admin.persona_management.pain_points'),
        'personality'    => __('admin.persona_management.personality'),
        'behavior_rules' => __('admin.persona_management.behavior_rules'),
        'domain_required' => __('domains.persona_domain_required'),
        'domain_failed'   => __('domains.persona_domain_failed'),
        'domain_changed'  => __('domains.persona_domain_changed'),
        'domains'         => collect(config('domains.list'))->mapWithKeys(fn ($d) => [$d => __('domains.labels.' . $d)])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const T = JSON.parse(document.getElementById('persona-i18n').textContent);
        const CSRF = () => document.querySelector('meta[name=csrf-token]').content;

        function adminPersonaGrid() {
            return {
                items: [], currentPage: 1, lastPage: 1, total: 0, isLoading: true, search: '',

                init() {
                    this.fetchData(1);
                    // Refresh grid setelah persona baru dibuat
                    window.addEventListener('persona-created', () => this.fetchData(1));
                },

                fetchData(page) {
                    this.isLoading = true;
                    let url = `{{ route("admin.persona.data") }}?page=${page}`;
                    if (this.search) url += `&search=${encodeURIComponent(this.search)}`;

                    fetch(url, { headers: { 'Accept': 'application/json' } })
                        .then(async r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                        .then(d => {
                            this.items = d.data;
                            this.currentPage = d.current_page;
                            this.lastPage = d.last_page;
                            this.total = d.total ?? this.items.length;
                            this.translatePending(d.pending || []);
                        })
                        .catch(err => console.error(err))
                        .finally(() => this.isLoading = false);
                },

                /* Deskripsi yang belum diterjemahkan diambil di latar belakang; tampilan awal memakai teks asli. */
                async translatePending(ids) {
                    if (!ids.length) return;
                    try {
                        const r = await fetch(`{{ route("admin.persona.translate") }}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' },
                            body: JSON.stringify({ ids })
                        });
                        if (!r.ok) return;
                        const map = (await r.json()).descriptions || {};
                        this.items = this.items.map(it => map[it.id] ? { ...it, description: map[it.id] } : it);
                    } catch (e) {
                        console.warn('Terjemahan deskripsi persona gagal', e);
                    }
                },

                async changeDomain(item, event) {
                    const previous = item.domain;
                    const value = event.target.value;
                    if (!value || value === previous) return;

                    try {
                        const r = await fetch(`/admin/persona/${item.id}/domain`, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' },
                            body: JSON.stringify({ domain: value })
                        });
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || d.message || T.domain_failed);
                        item.domain = value;
                        paToast(d.message || T.domain_changed, 'success');
                    } catch (err) {
                        event.target.value = previous || '';
                        paToast(err.message || T.domain_failed, 'error');
                    }
                },

                openDetail(id) { window.dispatchEvent(new CustomEvent('open-persona-detail', { detail: id })); },
                openCreate() { window.dispatchEvent(new CustomEvent('open-persona-create')); },

                confirmDelete(id, name) {
                    if (!confirm(T.delete_confirm.replace(':name', name))) return;

                    fetch(`/admin/persona/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || T.delete_failed);
                        return d;
                    })
                    .then(() => this.fetchData(this.currentPage))
                    .catch(err => alert(err.message));
                }
            }
        }

        function adminPersonaDetail() {
            return {
                isOpen: false, isLoading: false, title: '', data: null,
                listSections: [
                    { key: 'goals',          label: T.goals },
                    { key: 'beliefs',        label: T.beliefs },
                    { key: 'expertise',      label: T.expertise },
                    { key: 'pain_points',    label: T.pain_points },
                    { key: 'personality',    label: T.personality },
                    { key: 'behavior_rules', label: T.behavior_rules },
                ],
                init() {
                    window.addEventListener('open-persona-detail', async (e) => {
                        this.isOpen = true; this.isLoading = true; this.data = null;
                        try {
                            const res = await fetch(`/admin/persona/${e.detail}`, { headers: { 'Accept': 'application/json' } });
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            const d = await res.json();
                            this.title = d.name || T.detail_title;
                            this.data = d.persona_json || {};
                        } catch (err) {
                            this.isOpen = false;
                            alert(T.detail_failed);
                        } finally {
                            this.isLoading = false;
                        }
                    });
                },
                close() { this.isOpen = false; }
            }
        }

        function adminPersonaCreate() {
            return {
                isOpen: false, isSaving: false, errorMsg: '', jsonError: '',
                form: {
                    name: '', description: '', version: 'v1', is_active: true, domain: '',
                    persona_json: '{\n  "identity": {\n    "name": "",\n    "age": 0,\n    "gender": "",\n    "occupation": "",\n    "role": "",\n    "organization": ""\n  },\n  "background": {\n    "education": "",\n    "experience": "",\n    "location": "",\n    "domain": ""\n  },\n  "expertise": [],\n  "personality": [],\n  "communication_style": {\n    "tone": "",\n    "formality": "",\n    "verbosity": ""\n  },\n  "goals": [],\n  "pain_points": [],\n  "beliefs": [],\n  "behavior_rules": [],\n  "story": "",\n  "stakeholder": {\n    "business_process": "",\n    "daily_activities": [],\n    "pain_points": [],\n    "needs": [],\n    "expectations": [],\n    "constraints": []\n  }\n}'
                },
                init() {
                    window.addEventListener('open-persona-create', () => {
                        this.isOpen = true; this.errorMsg = ''; this.jsonError = '';
                    });
                },
                close() { this.isOpen = false; },

                formatJson() {
                    try {
                        this.form.persona_json = JSON.stringify(JSON.parse(this.form.persona_json), null, 2);
                        this.jsonError = '';
                    } catch (e) {
                        this.jsonError = T.json_invalid + ': ' + e.message;
                    }
                },

                submit() {
                    this.errorMsg = ''; this.jsonError = '';
                    if (!this.form.domain) { this.errorMsg = T.domain_required; return; }
                    try { JSON.parse(this.form.persona_json); }
                    catch (e) { this.jsonError = T.json_invalid + ': ' + e.message; return; }

                    this.isSaving = true;
                    fetch(`{{ route("admin.persona.store") }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF(),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.form)
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || d.message || T.save_failed);
                        return d;
                    })
                    .then(() => {
                        this.close();
                        window.dispatchEvent(new CustomEvent('persona-created'));
                    })
                    .catch(err => { this.errorMsg = err.message; })
                    .finally(() => { this.isSaving = false; });
                }
            }
        }
    </script>
@endsection