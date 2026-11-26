@extends('layouts.admin')

@section('title', __('admin.projects.title') . ' — PAIRE')
@section('page-title', __('admin.projects.title'))

@section('content')
    <div x-data="adminProjectTable()" x-init="fetchData(1)">

        {{-- Filter --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.projects.search_label') }}</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.projects.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500">
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.projects.date_from') }}</label>
                    <input type="date" x-model="startDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.projects.date_to') }}</label>
                    <input type="date" x-model="endDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <button @click="resetFilter" class="w-full md:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-100 transition">{{ __('admin.projects.reset') }}</button>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.projects.col_no') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.projects.col_project') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.projects.col_owner') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.projects.col_sessions') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.projects.col_summaries') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.projects.col_created') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.projects.col_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="isLoading">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.projects.loading') }}</td></tr>
                        </template>
                        <template x-if="!isLoading && items.length === 0">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.projects.empty') }}</td></tr>
                        </template>
                        <template x-for="(item, index) in items" :key="item.id">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-sm text-gray-700" x-text="(currentPage - 1) * 15 + index + 1"></td>
                                <td class="py-4 px-6 max-w-xs">
                                    <p class="text-sm font-semibold text-navy-900 truncate" x-text="item.name"></p>
                                    <p class="text-xs text-gray-500 mt-0.5 truncate" x-text="item.description || T.no_description"></p>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="text-sm text-gray-700" x-text="item.user_name"></p>
                                    <p class="text-xs text-gray-500" x-text="item.user_email"></p>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800" x-text="item.sessions_count"></span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800" x-text="item.summaries_count"></span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500" x-text="item.created_at"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="openDetail(item.id)" class="p-1.5 text-navy-600 hover:bg-navy-100 rounded-lg transition" :title="T.detail">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <button @click="confirmDelete(item)" class="p-1.5 text-red-600 hover:bg-red-100 rounded-lg transition" :title="T.delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                <span class="text-sm text-gray-500"
                      x-text="T.page_info.replace(':current', currentPage).replace(':last', lastPage).replace(':total', total)"></span>
                <div class="flex gap-2">
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.projects.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.projects.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div x-data="adminProjectDetail()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white text-gray-900 rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900" x-text="data ? data.name : T.detail_title"></h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-5">
                <template x-if="isLoading"><p class="text-center text-gray-500">{{ __('admin.projects.detail_loading') }}</p></template>

                <template x-if="!isLoading && data">
                    <div class="space-y-5 text-sm text-gray-700">
                        <p class="whitespace-pre-wrap leading-relaxed" x-text="data.description || T.no_description"></p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
                                <span class="text-xs font-semibold text-gray-500 block">{{ __('admin.projects.detail_owner') }}</span>
                                <p class="font-medium text-gray-800" x-text="data.user_name"></p>
                                <p class="text-xs text-gray-500" x-text="data.user_email"></p>
                            </div>
                            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
                                <span class="text-xs font-semibold text-gray-500 block">{{ __('admin.projects.col_created') }}</span>
                                <p class="font-medium text-gray-800" x-text="data.created_at"></p>
                            </div>
                            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
                                <span class="text-xs font-semibold text-gray-500 block">{{ __('admin.projects.detail_summaries') }}</span>
                                <p class="font-medium text-gray-800" x-text="data.summaries_count"></p>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-bold text-navy-700 mb-2">{{ __('admin.projects.detail_sessions') }} (<span x-text="data.sessions.length"></span>)</h4>
                            <p x-show="!data.sessions.length" class="text-gray-500">{{ __('admin.projects.no_sessions') }}</p>
                            <div class="space-y-2">
                                <template x-for="s in data.sessions" :key="s.id">
                                    <a :href="s.chat_url" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 transition">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-navy-900 truncate" x-text="s.title"></p>
                                            <p class="text-xs text-gray-500" x-text="T.messages_count.replace(':n', s.messages_count) + ' · ' + s.created_at"></p>
                                        </div>
                                        <span class="shrink-0 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-navy-100 text-navy-800" x-text="s.topology"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Konfigurasi & teks terjemahan untuk JavaScript --}}
    <script type="application/json" id="admin-project-cfg">
    {!! json_encode([
        'data_url'       => route('admin.projects.data'),
        'show_url'       => route('admin.projects.show', '__ID__'),
        'destroy_url'    => route('admin.projects.destroy', '__ID__'),
        'detail'         => __('admin.projects.detail'),
        'delete'         => __('admin.projects.delete'),
        'delete_confirm' => __('admin.projects.delete_confirm'),
        'delete_failed'  => __('admin.projects.delete_failed'),
        'detail_title'   => __('admin.projects.detail_title'),
        'detail_failed'  => __('admin.projects.detail_failed'),
        'no_description' => __('admin.projects.no_description'),
        'messages_count' => __('admin.projects.messages_count'),
        'page_info'      => __('admin.projects.page_info'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const T = JSON.parse(document.getElementById('admin-project-cfg').textContent);
        const CSRF = () => document.querySelector('meta[name=csrf-token]').content;

        function adminProjectTable() {
            return {
                items: [], currentPage: 1, lastPage: 1, total: 0, isLoading: true,
                search: '', startDate: '', endDate: '',

                fetchData(page) {
                    this.isLoading = true;
                    let url = `${T.data_url}?page=${page}`;
                    if (this.search) url += `&search=${encodeURIComponent(this.search)}`;
                    if (this.startDate) url += `&start_date=${this.startDate}`;
                    if (this.endDate) url += `&end_date=${this.endDate}`;

                    fetch(url, { headers: { 'Accept': 'application/json' } })
                        .then(async r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                        .then(d => {
                            this.items = d.data;
                            this.currentPage = d.current_page;
                            this.lastPage = d.last_page;
                            this.total = d.total ?? this.items.length;
                        })
                        .catch(err => console.error(err))
                        .finally(() => this.isLoading = false);
                },

                resetFilter() {
                    this.search = ''; this.startDate = ''; this.endDate = '';
                    this.fetchData(1);
                },

                openDetail(id) { window.dispatchEvent(new CustomEvent('open-project-detail', { detail: id })); },

                async confirmDelete(item) {
                    const ok = await paConfirm({
                        message: T.delete_confirm
                            .replace(':name', item.name)
                            .replace(':email', item.user_email)
                            .replace(':n', item.sessions_count),
                    });
                    if (!ok) return;

                    fetch(T.destroy_url.replace('__ID__', item.id), {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.message || T.delete_failed);
                        return d;
                    })
                    .then(d => {
                        paToast(d.message || '', 'success');
                        this.items = this.items.filter(x => x.id !== item.id);
                        if (this.items.length === 0 && this.currentPage > 1) {
                            this.fetchData(this.currentPage - 1);
                        } else {
                            this.total = Math.max(0, this.total - 1);
                        }
                    })
                    .catch(err => paToast(err.message || T.delete_failed, 'error'));
                }
            };
        }

        function adminProjectDetail() {
            return {
                isOpen: false, isLoading: false, data: null,
                init() {
                    window.addEventListener('open-project-detail', async (e) => {
                        this.isOpen = true; this.isLoading = true; this.data = null;
                        try {
                            const res = await fetch(T.show_url.replace('__ID__', e.detail), { headers: { 'Accept': 'application/json' } });
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            this.data = await res.json();
                        } catch (err) {
                            this.isOpen = false;
                            paToast(T.detail_failed, 'error');
                        } finally {
                            this.isLoading = false;
                        }
                    });
                },
                close() { this.isOpen = false; }
            };
        }
    </script>
@endsection