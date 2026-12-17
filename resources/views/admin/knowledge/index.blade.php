@extends('layouts.admin')

@section('title', __('admin.knowledge.title') . ' — PAIRE')
@section('page-title', __('admin.knowledge.title'))

@section('content')
    <div x-data="adminKnowledgeTable()">

        {{-- Toolbar: Search + Upload --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg mb-6">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.knowledge.search_label') }}</label>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData(1)"
                           placeholder="{{ __('admin.knowledge.search_placeholder') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500">
                </div>
                <button @click="openUpload()"
                        class="w-full md:w-auto px-5 py-2.5 rounded-xl bg-navy-600 hover:bg-navy-700 text-white text-sm font-semibold shadow transition">
                    + {{ __('admin.knowledge.upload') }}
                </button>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.knowledge.col_no') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.knowledge.col_title') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.knowledge.col_filename') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.knowledge.col_type') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('domains.adm_col_domain') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('domains.adm_col_scope') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('domains.adm_col_status') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.knowledge.col_chunks') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase">{{ __('admin.knowledge.col_uploaded') }}</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase text-center">{{ __('admin.knowledge.col_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="isLoading">
                            <tr><td colspan="10" class="text-center py-8 text-gray-500">{{ __('admin.knowledge.loading') }}</td></tr>
                        </template>
                        <template x-if="!isLoading && items.length === 0">
                            <tr><td colspan="10" class="text-center py-8 text-gray-500">{{ __('admin.knowledge.empty') }}</td></tr>
                        </template>
                        <template x-for="(item, index) in items" :key="item.id">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-sm text-gray-700" x-text="(currentPage - 1) * 15 + index + 1"></td>
                                <td class="py-4 px-6">
                                    <p class="text-sm font-semibold text-navy-900" x-text="item.title"></p>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-600 break-all" x-text="item.file_name"></td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 uppercase" x-text="item.document_type"></span>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-600">
                                    <p x-text="item.domain ? (T.domains[item.domain] || item.domain) : T.domain_general"></p>
                                    <p class="text-gray-400 uppercase" x-text="item.language"></p>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-600">
                                    <template x-if="item.project_name">
                                        <div>
                                            <p class="font-medium text-gray-700" x-text="item.project_name"></p>
                                            <p class="text-gray-400" x-text="(item.is_shared ? T.scope_shared : T.scope_private) + ' · ' + (item.owner_name || T.owner_admin)"></p>
                                        </div>
                                    </template>
                                    <template x-if="!item.project_name">
                                        <div>
                                            <p class="font-medium text-gray-700" x-text="T.scope_global"></p>
                                            <p class="text-gray-400" x-text="item.owner_name || T.owner_admin"></p>
                                        </div>
                                    </template>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium"
                                          :class="{
                                              'bg-emerald-100 text-emerald-800': item.status === 'ready',
                                              'bg-amber-100 text-amber-800': item.status === 'processing',
                                              'bg-red-100 text-red-800': item.status === 'failed',
                                          }"
                                          :title="item.status_message || ''"
                                          x-text="T['status_' + item.status] || item.status"></span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800" x-text="T.chunk_count.replace(':n', item.total_chunks)"></span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-500" x-text="item.uploaded_at"></td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="openPreview(item.id, item.title)" class="p-1.5 text-navy-600 hover:bg-navy-100 rounded-lg transition" :title="T.preview">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <button @click="confirmDelete(item.id, item.title)" class="p-1.5 text-red-600 hover:bg-red-100 rounded-lg transition" :title="T.delete">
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
                    <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.knowledge.prev') }}</button>
                    <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">{{ __('admin.knowledge.next') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PREVIEW --}}
    <div x-data="adminKnowledgePreview()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white text-gray-900 rounded-3xl shadow-2xl w-full max-w-6xl h-[90vh] flex flex-col overflow-hidden border border-gray-200" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900" x-text="title"></h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <div class="flex-1 overflow-hidden bg-gray-100">
                <template x-if="isOpen && src">
                    <iframe :src="src" class="w-full h-full border-0 bg-white"></iframe>
                </template>
            </div>
        </div>
    </div>

    {{-- MODAL UPLOAD --}}
    <div x-data="adminKnowledgeUpload()" x-show="isOpen" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @keydown.escape.window="close()">
        <div class="bg-white text-gray-900 rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">{{ __('admin.knowledge.upload_title') }}</h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">{{ __('admin.knowledge.field_file') }} <span class="text-red-500">*</span></label>
                    <input type="file" @change="handleFile($event)" accept=".pdf,.docx,.txt,.md,.markdown"
                           class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm [color-scheme:light]">
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.knowledge.upload_hint') }}</p>
                    <p x-show="fileName" class="text-xs text-emerald-600 mt-1" x-text="T.selected.replace(':name', fileName).replace(':size', fileSize)"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">{{ __('admin.knowledge.field_title') }}</label>
                    <input type="text" x-model="form.title" placeholder="{{ __('admin.knowledge.title_placeholder') }}"
                           class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">{{ __('admin.knowledge.field_description') }}</label>
                    <textarea x-model="form.description" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">{{ __('domains.adm_field_domain') }}</label>
                        <select x-model="form.domain" class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm">
                            <option value="">{{ __('domains.adm_domain_none') }}</option>
                            <template x-for="(label, slug) in T.domains" :key="slug">
                                <option :value="slug" x-text="label"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">{{ __('domains.adm_field_language') }}</label>
                        <select x-model="form.language" class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm">
                            <option value="id">{{ __('domains.languages.id') }}</option>
                            <option value="en">{{ __('domains.languages.en') }}</option>
                        </select>
                    </div>
                </div>
                <p class="text-xs text-gray-500 -mt-2">{{ __('domains.adm_domain_hint') }}</p>
                <p x-show="errorMsg" class="text-sm text-red-600" x-text="errorMsg"></p>
                <p x-show="isUploading" class="text-sm text-navy-600">
                    ⏳ {{ __('admin.knowledge.processing_note') }}
                </p>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">
                <button @click="close()" :disabled="isUploading" class="px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-100 disabled:opacity-50">{{ __('admin.knowledge.cancel') }}</button>
                <button @click="submit()" :disabled="isUploading || !file" class="px-5 py-2 rounded-xl bg-navy-600 hover:bg-navy-700 text-white text-sm font-semibold disabled:opacity-50" x-text="isUploading ? T.processing : T.upload_process"></button>
            </div>
        </div>
    </div>

    {{-- Dialog konfirmasi & toast --}}
    @include('partials.ui-feedback')

    {{-- Teks terjemahan untuk JavaScript (tag JSON tidak diperiksa sebagai JS oleh editor) --}}
    <script type="application/json" id="knowledge-i18n">
    {!! json_encode([
        'preview'        => __('admin.knowledge.preview'),
        'delete'         => __('admin.knowledge.delete'),
        'delete_confirm' => __('admin.knowledge.delete_confirm'),
        'delete_failed'  => __('admin.knowledge.delete_failed'),
        'page_info'      => __('admin.knowledge.page_info'),
        'chunk_count'    => __('admin.knowledge.chunk_count'),
        'preview_title'  => __('admin.knowledge.preview_title'),
        'selected'       => __('admin.knowledge.selected'),
        'choose_file'    => __('admin.knowledge.choose_file'),
        'processing'     => __('admin.knowledge.processing'),
        'upload_process' => __('admin.knowledge.upload_process'),
        'upload_failed'  => __('admin.knowledge.upload_failed'),
        'upload_success' => __('admin.knowledge.upload_success'),
        'total_chunks'   => __('admin.knowledge.total_chunks'),
        'total_embeddings' => __('admin.knowledge.total_embeddings'),
        'domains'          => collect(config('domains.list'))->mapWithKeys(fn ($d) => [$d => __('domains.labels.' . $d)])->all(),
        'domain_general'   => __('domains.adm_domain_none'),
        'scope_global'     => __('domains.adm_scope_global'),
        'scope_shared'     => __('domains.adm_scope_shared'),
        'scope_private'    => __('domains.adm_scope_private'),
        'owner_admin'      => __('domains.adm_owner_admin'),
        'status_processing' => __('domains.k_status_processing'),
        'status_ready'     => __('domains.k_status_ready'),
        'status_failed'    => __('domains.k_status_failed'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
    </script>

    <script>
        const T = JSON.parse(document.getElementById('knowledge-i18n').textContent);
        const CSRF = () => document.querySelector('meta[name=csrf-token]').content;

        function adminKnowledgeTable() {
            return {
                items: [], currentPage: 1, lastPage: 1, total: 0, isLoading: true, search: '',

                init() {
                    this.fetchData(1);
                    window.addEventListener('knowledge-refresh', () => this.fetchData(1));
                },

                fetchData(page) {
                    this.isLoading = true;
                    let url = `{{ route("admin.knowledge.data") }}?page=${page}`;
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

                openUpload() { window.dispatchEvent(new CustomEvent('open-knowledge-upload')); },
                openPreview(id, title) { window.dispatchEvent(new CustomEvent('open-knowledge-preview', { detail: { id, title } })); },

                async confirmDelete(id, title) {
                    if (!(await paConfirm({ message: T.delete_confirm.replace(':title', title) }))) return;

                    fetch(`/admin/knowledge/${id}`, {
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

        function adminKnowledgePreview() {
            return {
                isOpen: false, title: '', src: '',
                init() {
                    window.addEventListener('open-knowledge-preview', (e) => {
                        this.title = e.detail.title || T.preview_title;
                        this.src = `/admin/knowledge/${e.detail.id}/file`;
                        this.isOpen = true;
                    });
                },
                close() { this.isOpen = false; this.src = ''; }
            }
        }

        function adminKnowledgeUpload() {
            return {
                isOpen: false, isUploading: false, errorMsg: '', file: null, fileName: '', fileSize: '',
                form: { title: '', description: '', domain: '', language: 'id' },

                init() {
                    window.addEventListener('open-knowledge-upload', () => {
                        this.isOpen = true; this.errorMsg = ''; this.file = null; this.fileName = ''; this.fileSize = '';
                        this.form = { title: '', description: '', domain: '', language: 'id' };
                    });
                },
                close() { if (!this.isUploading) this.isOpen = false; },

                handleFile(e) {
                    const f = e.target.files[0];
                    if (!f) return;
                    this.file = f;
                    this.fileName = f.name;
                    this.fileSize = (f.size / 1024 / 1024).toFixed(2) + ' MB';
                },

                submit() {
                    if (!this.file) { this.errorMsg = T.choose_file; return; }

                    const fd = new FormData();
                    fd.append('file', this.file);
                    fd.append('title', this.form.title || '');
                    fd.append('description', this.form.description || '');
                    fd.append('domain', this.form.domain || '');
                    fd.append('language', this.form.language || 'id');

                    this.isUploading = true;
                    this.errorMsg = '';

                    fetch(`{{ route("admin.knowledge.upload") }}`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' },
                        body: fd
                    })
                    .then(async r => {
                        const d = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(d.error || d.message || T.upload_failed);
                        return d;
                    })
                    .then((d) => {
                        this.isUploading = false;
                        this.close();
                        window.dispatchEvent(new CustomEvent('knowledge-refresh'));
                        paToast((d.message || T.upload_success)
                            + ' · ' + T.total_chunks + ': ' + (d.data?.total_chunks ?? '-')
                            + ' · ' + T.total_embeddings + ': ' + (d.data?.total_embeddings ?? '-'), 'success');
                    })
                    .catch(err => {
                        this.errorMsg = err.message;
                        this.isUploading = false;
                    });
                }
            }
        }
    </script>
@endsection