@extends('layouts.admin')

@section('title', __('admin.users.title') . ' — PAIRE')
@section('page-title', __('admin.users.title'))

@section('content')
    <div x-data="adminUsersTable()">

        {{-- Toolbar: Search --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.users.search_label') }}</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.users.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500">
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.users.col_no') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.users.col_name') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.users.col_email') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.users.col_role') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.users.col_status') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.users.col_joined') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.users.col_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="isLoading">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.users.loading') }}</td></tr>
                        </template>
                        <template x-if="!isLoading && items.length === 0">
                            <tr><td colspan="7" class="text-center py-8 text-gray-500">{{ __('admin.users.empty') }}</td></tr>
                        </template>
                        <template x-for="(item, index) in items" :key="item.id">
                            <tr class="transition-colors" :class="item.reset_requested ? 'bg-red-50/70 hover:bg-red-50' : 'hover:bg-gray-50'">
                                <td class="py-4 px-6 text-sm text-gray-700" x-text="(currentPage - 1) * 15 + index + 1"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2">
                                        <template x-if="item.reset_requested">
                                            <span class="relative flex h-2.5 w-2.5 shrink-0" :title="T.reset_badge + ' · ' + item.reset_requested_at">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                                            </span>
                                        </template>
                                        <p class="text-sm font-semibold text-navy-900" x-text="item.name"></p>
                                    </div>
                                    <p class="text-xs text-red-600 mt-0.5" x-show="item.reset_requested" x-text="T.reset_badge + ' · ' + item.reset_requested_at"></p>
                                    <p class="text-xs text-gray-500 mt-0.5" x-show="item.is_self" x-text="T.you"></p>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600" x-text="item.email"></td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium uppercase"
                                          :class="item.role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-navy-100 text-navy-800'"
                                          x-text="item.role === 'admin' ? T.role_admin : T.role_user"></span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium"
                                          :class="item.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800'"
                                          x-text="'● ' + (item.is_active ? T.active : T.inactive)"></span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500" x-text="item.created_at"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="confirmReset(item)" :disabled="!item.can_reset"
                                                class="p-1.5 text-amber-600 hover:bg-amber-100 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed"
                                                :title="T.reset_password">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                        </button>
                                        <button @click="confirmDelete(item)" :disabled="!item.can_delete"
                                                class="p-1.5 text-red-600 hover:bg-red-100 rounded-lg transition disabled:opacity-30 disabled:cursor-not-allowed"
                                                :title="T.delete">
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
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.users.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.users.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Dialog konfirmasi & toast --}}
    @include('partials.ui-feedback')

    {{-- Teks terjemahan untuk JavaScript (tag JSON tidak diperiksa sebagai JS oleh editor) --}}
    <script type="application/json" id="users-i18n">
    {!! json_encode([
        'you'            => __('admin.users.you'),
        'role_admin'     => __('admin.users.role_admin'),
        'role_user'      => __('admin.users.role_user'),
        'active'         => __('admin.users.active'),
        'inactive'       => __('admin.users.inactive'),
        'reset_password' => __('admin.users.reset_password'),
        'reset_confirm'  => __('admin.users.reset_confirm'),
        'reset_failed'   => __('admin.users.reset_failed'),
        'reset_badge'    => __('forgot.admin_badge'),
        'delete'         => __('admin.users.delete'),
        'delete_confirm' => __('admin.users.delete_confirm'),
        'delete_failed'  => __('admin.users.delete_failed'),
        'page_info'      => __('admin.users.page_info'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const T = JSON.parse(document.getElementById('users-i18n').textContent);
        const CSRF = () => document.querySelector('meta[name=csrf-token]').content;

        function adminUsersTable() {
            return {
                items: [], currentPage: 1, lastPage: 1, total: 0, isLoading: true, search: '',

                init() {
                    this.fetchData(1);
                    // Segarkan diam-diam tiap 30 detik agar permintaan baru muncul tanpa reload
                    setInterval(() => { if (!document.hidden) this.fetchData(this.currentPage, true); }, 30000);
                },

                fetchData(page, silent = false) {
                    if (!silent) this.isLoading = true;
                    let url = `{{ route("admin.users.data") }}?page=${page}`;
                    if (this.search) url += `&search=${encodeURIComponent(this.search)}`;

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

                async confirmReset(item) {
                    const ok = await paConfirm({
                        message: T.reset_confirm.replace(':name', item.name),
                        confirmText: T.reset_password
                    });
                    if (!ok) return;

                    fetch(`/admin/users/${item.id}/reset-password`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || T.reset_failed);
                        return d;
                    })
                    .then(d => {
                        paToast(d.message || PA_UI.deleted, 'success');
                        this.fetchData(this.currentPage, true);
                    })
                    .catch(err => paToast(err.message, 'error'));
                },

                async confirmDelete(item) {
                    if (!(await paConfirm({ message: T.delete_confirm.replace(':name', item.name).replace(':email', item.email) }))) return;

                    fetch(`/admin/users/${item.id}`, {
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
                        this.fetchData(this.currentPage);
                    })
                    .catch(err => paToast(err.message, 'error'));
                }
            }
        }
    </script>
@endsection