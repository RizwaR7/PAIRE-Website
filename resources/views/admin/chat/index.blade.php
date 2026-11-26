@extends('layouts.admin')

@section('title', __('admin.chat.title') . ' — PAIRE')
@section('page-title', __('admin.chat.title'))

@section('content')
    <div x-data="chatDataTable()" x-init="fetchData(1)">

        {{-- Header & Filter --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.chat.search_label') }} Session</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.chat.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                </div>
                <div class="w-full md:w-52">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.chat.col_project') }}</label>
                    <select x-model="project" @change="fetchData(1)"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:ring-2 focus:ring-navy-500 focus:border-transparent transition [color-scheme:light]">
                        <option value="">{{ __('admin.chat.project_all') }}</option>
                        <option value="none">{{ __('admin.chat.project_none') }}</option>
                        @foreach (($projects ?? []) as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.chat.date_from') }}</label>
                    <input type="date" x-model="startDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.chat.date_to') }}</label>
                    <input type="date" x-model="endDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <button @click="resetFilter" class="w-full md:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-100 transition">{{ __('admin.chat.reset') }}</button>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_id') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_title') }} / {{ __('admin.chat.col_user') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_project') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_topology') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.userstory.col_count') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_created') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.chat.col_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="isLoading">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.chat.loading') }}</td></tr>
                        </template>
                        <template x-if="!isLoading && items.length === 0">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.chat.empty') }}</td></tr>
                        </template>
                        <template x-for="(item, index) in items" :key="item.id">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-sm text-gray-700" x-text="(currentPage - 1) * 15 + index + 1"></td>
                                <td class="py-4 px-6">
                                    <p class="text-sm font-semibold text-navy-900" x-text="item.title"></p>
                                    <p class="text-xs text-gray-500 mt-0.5" x-text="item.user_name + ' (' + item.user_email + ')'"></p>
                                </td>
                                <td class="py-4 px-6">
                                    <template x-if="item.project_name">
                                        <span class="inline-flex items-center gap-1.5 max-w-[12rem] px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100" :title="item.project_name">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                                            <span class="truncate" x-text="item.project_name"></span>
                                        </span>
                                    </template>
                                    <template x-if="!item.project_name">
                                        <span class="text-xs text-gray-400">—</span>
                                    </template>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold ring-1 ring-inset"
                                          :class="{
                                              'bg-sky-50 text-sky-700 ring-sky-100': item.topology === 'T1',
                                              'bg-amber-50 text-amber-700 ring-amber-100': item.topology === 'T2',
                                              'bg-emerald-50 text-emerald-700 ring-emerald-100': item.topology === 'T3',
                                              'bg-gray-50 text-gray-700 ring-gray-200': !['T1','T2','T3'].includes(item.topology)
                                          }" x-text="item.topology"></span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800" x-text="item.us_count + ' US'"></span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500" x-text="item.created_at"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a :href="`/admin/chat/${item.id}`" class="p-1.5 text-navy-600 hover:bg-navy-100 rounded-lg transition" :title="T.detail">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a :href="`/admin/chat/${item.id}/download-transcript`" class="p-1.5 text-blue-600 hover:bg-blue-100 rounded-lg transition" :title="T.download">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                        <button @click="confirmDelete(item.id)" class="p-1.5 text-red-600 hover:bg-red-100 rounded-lg transition" :title="T.delete">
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
                <span class="text-sm text-gray-500" x-text="T.page_info.replace(':current', currentPage).replace(':last', lastPage)"></span>
                <div class="flex gap-2">
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.chat.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.chat.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Dialog konfirmasi & toast --}}
    @include('partials.ui-feedback')

    {{-- Teks terjemahan untuk JavaScript --}}
    <script type="application/json" id="chat-i18n">
    {!! json_encode([
        'detail'         => __('admin.chat.detail'),
        'download'       => __('admin.chat.download'),
        'delete'         => __('admin.chat.delete'),
        'delete_confirm' => __('admin.chat.confirm_delete_messages'),
        'delete_failed'  => __('admin.chat.delete_failed'),
        'page_info'      => __('admin.chat.page_info'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const T = JSON.parse(document.getElementById('chat-i18n').textContent);
        const CSRF = () => document.querySelector('meta[name=csrf-token]').content;

        function chatDataTable() {
            return {
                items: [], currentPage: 1, lastPage: 1, isLoading: true,
                search: '', startDate: '', endDate: '', project: '',

                fetchData(page) {
                    this.isLoading = true;
                    let url = `{{ route("admin.chat.data") }}?page=${page}`;
                    if (this.search) url += `&search=${encodeURIComponent(this.search)}`;
                    if (this.project) url += `&project=${encodeURIComponent(this.project)}`;
                    if (this.startDate) url += `&start_date=${this.startDate}`;
                    if (this.endDate) url += `&end_date=${this.endDate}`;

                    fetch(url, { headers: { 'Accept': 'application/json' } })
                        .then(async r => {
                            if (!r.ok) throw new Error('HTTP ' + r.status);
                            return r.json();
                        })
                        .then(d => {
                            this.items = d.data; this.currentPage = d.current_page; this.lastPage = d.last_page;
                        })
                        .catch(err => console.error(err))
                        .finally(() => this.isLoading = false);
                },

                resetFilter() {
                    this.search = ''; this.project = ''; this.startDate = ''; this.endDate = '';
                    this.fetchData(1);
                },

                async confirmDelete(id) {
                    if (!(await paConfirm({ message: T.delete_confirm }))) return;

                    fetch(`/admin/chat/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || T.delete_failed);
                        return d;
                    })
                    .then(d => {
                        paToast(d.message || PA_UI.deleted, 'success');
                        this.items = this.items.filter(item => item.id !== id);
                        if (this.items.length === 0 && this.currentPage > 1) {
                            this.fetchData(this.currentPage - 1);
                        }
                    })
                    .catch(err => paToast(err.message || T.delete_failed, 'error'));
                }
            }
        }
    </script>
@endsection