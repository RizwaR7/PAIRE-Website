@extends('layouts.admin')

@section('title', __('admin.userstory.title') . ' — PAIRE')
@section('page-title', __('admin.userstory.title'))

@section('content')
    <div x-data="adminUserStoryTable()" x-init="fetchData(1)">

        {{-- Filter --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.userstory.search_label') }}</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.userstory.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500">
                </div>
                <div class="w-full md:w-56">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.chat.col_project') }}</label>
                    <select x-model="projectId" @change="fetchData(1)"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm">
                        <option value="">{{ __('admin.chat.project_all') }}</option>
                        <template x-for="p in projects" :key="p.id">
                            <option :value="p.id" x-text="p.name"></option>
                        </template>
                        <option value="none" x-show="hasNoProject">{{ __('admin.chat.project_none') }}</option>
                    </select>
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.userstory.date_from') }}</label>
                    <input type="date" x-model="startDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <div class="w-full md:w-auto">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.userstory.date_to') }}</label>
                    <input type="date" x-model="endDate" @change="fetchData(1)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                </div>
                <button @click="resetFilter" class="w-full md:w-auto px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-100 transition">{{ __('admin.userstory.reset') }}</button>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_id') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.userstory.col_session') }} / {{ __('admin.userstory.col_user') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.chat.col_topology') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.userstory.col_count') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.userstory.col_extracted') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.userstory.col_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="isLoading">
                            <tr><td colspan="6" class="text-center py-8 text-gray-500">{{ __('admin.userstory.loading') }}</td></tr>
                        </template>
                        <template x-if="!isLoading && items.length === 0">
                            <tr><td colspan="6" class="text-center py-8 text-gray-500">{{ __('admin.userstory.empty') }}</td></tr>
                        </template>
                        <template x-for="(item, index) in items" :key="item.id">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-sm text-gray-700" x-text="(currentPage - 1) * 15 + index + 1"></td>
                                <td class="py-4 px-6">
                                    <p class="text-sm font-semibold text-navy-900" x-text="item.title"></p>
                                    <p class="text-xs text-gray-500 mt-0.5" x-text="item.user_name + ' (' + item.user_email + ')'"></p>
                                    <p class="text-xs text-gray-500 mt-0.5" x-text="'{{ __('admin.chat.col_project') }}: ' + (item.project_name || '{{ __('admin.chat.project_none') }}')"></p>
                                </td>
                                <td class="py-4 px-6 text-sm font-medium text-gray-700" x-text="item.topology"></td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800" x-text="item.us_count + ' US'"></span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500" x-text="item.created_at"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="openDetail(item.id)" class="p-1.5 text-navy-600 hover:bg-navy-100 rounded-lg transition" :title="US_I18N.detail">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <a :href="`/admin/userstory/${item.id}/download`" class="p-1.5 text-blue-600 hover:bg-blue-100 rounded-lg transition" :title="US_I18N.download">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                        <button @click="confirmDelete(item.id)" class="p-1.5 text-red-600 hover:bg-red-100 rounded-lg transition" :title="US_I18N.delete">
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
                      x-text="US_I18N.page_info.replace(':current', currentPage).replace(':last', lastPage).replace(':total', total)"></span>
                <div class="flex gap-2">
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.userstory.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.userstory.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div x-data="adminModalDetail()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white text-gray-900 rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900" x-text="title"></h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-6">
                <template x-if="isLoading"><p class="text-center text-gray-500">{{ __('admin.userstory.detail_loading') }}</p></template>
                <template x-for="(us, idx) in userStories" :key="idx">
                    <div class="p-4 border border-gray-200 rounded-xl bg-gray-50 space-y-4">
                        <div>
                            <h4 class="font-bold text-navy-700 mb-2" x-text="us.id + ': ' + us.title"></h4>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap"
                               x-text="US_I18N.story_prefix.replace(':role', us.role).replace(':goal', us.goal).replace(':motivation', us.motivation)"></p>
                        </div>
                        <div>
                            <span class="font-semibold text-xs text-gray-500 block mb-1">{{ __('admin.userstory.concern_label') }}</span>
                            <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
                                <template x-for="c in us.concerns"><li x-text="c" class="whitespace-pre-wrap"></li></template>
                            </ul>
                        </div>
                        <div>
                            <span class="font-semibold text-xs text-gray-500 block mb-1">{{ __('admin.userstory.criteria_label') }}</span>
                            <ul class="list-decimal pl-5 text-sm text-gray-700 space-y-1">
                                <template x-for="ac in us.acceptance_criteria">
                                    <li x-text="US_I18N.ac_format.replace(':given', ac.given).replace(':when', ac.when).replace(':then', ac.then)" class="whitespace-pre-wrap"></li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Dialog konfirmasi & toast --}}
    @include('partials.ui-feedback')

    {{-- Teks terjemahan untuk JavaScript (tag JSON tidak diperiksa sebagai JS oleh editor) --}}
    <script type="application/json" id="us-i18n">
    {!! json_encode([
        'detail'         => __('admin.userstory.detail'),
        'download'       => __('admin.userstory.download'),
        'delete'         => __('admin.userstory.delete'),
        'delete_confirm' => __('admin.userstory.delete_confirm'),
        'delete_failed'  => __('admin.userstory.delete_failed'),
        'page_info'      => __('admin.userstory.page_info'),
        'story_prefix'   => __('admin.userstory.story_prefix'),
        'ac_format'      => __('admin.userstory.ac_format'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const US_I18N = JSON.parse(document.getElementById('us-i18n').textContent);

        function adminUserStoryTable() {
            return {
                items: [], currentPage: 1, lastPage: 1, total: 0, isLoading: true,
                search: '', startDate: '', endDate: '', projectId: '', projects: [], hasNoProject: false,

                fetchData(page) {
                    this.isLoading = true;
                    let url = `{{ route("admin.userstory.data") }}?page=${page}`;
                    if (this.search) url += `&search=${encodeURIComponent(this.search)}`;
                    if (this.startDate) url += `&start_date=${this.startDate}`;
                    if (this.endDate) url += `&end_date=${this.endDate}`;
                    if (this.projectId) url += `&project_id=${encodeURIComponent(this.projectId)}`;

                    fetch(url, { headers: { 'Accept': 'application/json' } })
                        .then(async r => {
                            if (!r.ok) throw new Error('HTTP ' + r.status);
                            return r.json();
                        })
                        .then(d => {
                            this.items = d.data;
                            this.currentPage = d.current_page;
                            this.lastPage = d.last_page;
                            this.total = d.total ?? this.items.length;
                            this.projects = d.projects || [];
                            this.hasNoProject = !!d.has_no_project;
                        })
                        .catch(err => console.error(err))
                        .finally(() => this.isLoading = false);
                },

                resetFilter() {
                    this.search = ''; this.startDate = ''; this.endDate = ''; this.projectId = '';
                    this.fetchData(1);
                },

                async confirmDelete(id) {
                    if (!(await paConfirm({ message: US_I18N.delete_confirm }))) return;

                    fetch(`/admin/userstory/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        }
                    })
                    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                    .then(d => {
                        paToast((d && d.message) || PA_UI.deleted, 'success');
                        this.items = this.items.filter(item => item.id !== id);
                        if (this.items.length === 0 && this.currentPage > 1) {
                            this.fetchData(this.currentPage - 1);
                        }
                    })
                    .catch(() => paToast(US_I18N.delete_failed, 'error'));
                },

                openDetail(id) {
                    window.dispatchEvent(new CustomEvent('open-detail', { detail: id }));
                }
            }
        }

        function adminModalDetail() {
            return {
                isOpen: false, isLoading: false, title: '', userStories: [],
                init() {
                    window.addEventListener('open-detail', async (e) => {
                        this.isOpen = true; this.isLoading = true; this.userStories = [];
                        try {
                            const res = await fetch(`/admin/userstory/${e.detail}/details`, { headers: { 'Accept': 'application/json' } });
                            const data = await res.json();
                            this.title = data.session_title;
                            this.userStories = data.user_stories;
                        } catch (err) {
                            console.error(err);
                        } finally {
                            this.isLoading = false;
                        }
                    });
                },
                close() { this.isOpen = false; }
            }
        }
    </script>
@endsection