@extends('layouts.dashboard')

@section('header', __('story.page_title'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="text-center sm:text-left">
        <h1 class="text-2xl sm:text-3xl font-display font-bold pa-text mb-2">{{ __('story.title') }}</h1>
        <p class="pa-muted text-sm">{{ __('story.subtitle') }}</p>
    </div>

    {{-- ═════════════ UPLOAD SECTION (tetap putih di mode malam) ═════════════ --}}
    <div class="light-zone pa-surface rounded-2xl border pa-border shadow-sm p-6 sm:p-8"
         x-data="uploadForm()">

        <h2 class="text-lg font-semibold pa-text mb-4">{{ __('story.upload_title') }}</h2>

        <form @submit.prevent="submitUpload" class="flex flex-col sm:flex-row items-start gap-4">
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium mb-1.5 pa-text">{{ __('story.upload_label') }}</label>
                <input type="file" x-ref="fileInput" accept=".pdf" required
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm text-gray-900 dark:text-white file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-navy-100 file:text-navy-700 hover:file:bg-navy-200 dark:file:bg-navy-800 dark:file:text-navy-300 transition">
            </div>

            <div class="w-full sm:w-auto pt-0 sm:pt-7">
                <button type="submit" :disabled="isUploading"
                        class="w-full sm:w-auto px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md disabled:opacity-50 flex items-center justify-center gap-2">
                    <svg x-show="isUploading" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isUploading ? '{{ __('story.upload_button_loading') }}' : '{{ __('story.upload_button') }}'"></span>
                </button>
            </div>
        </form>

        <p class="text-xs pa-muted mt-2">{{ __('story.upload_hint') }}</p>
        <div x-show="message" x-cloak class="mt-4 p-3 rounded-xl text-sm" :class="isError ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700'" x-text="message"></div>
    </div>

    {{-- ═════════════ TABEL LIST (tetap putih di mode malam) ═════════════ --}}
    <div class="light-zone pa-surface rounded-2xl border pa-border shadow-sm overflow-hidden"
         x-data="dataTable()" x-init="fetchData(1)">

        {{-- Filter & pencarian (AJAX: hanya isi tabel yang dimuat ulang) --}}
        <div class="p-4 sm:p-5 border-b pa-border flex flex-col md:flex-row items-end gap-3">
            <div class="flex-1 w-full">
                <label class="block text-xs font-medium mb-1 pa-muted">{{ __('story.search_label') }}</label>
                <input type="text" x-model="search" @input.debounce.400ms="fetchData(1)"
                       placeholder="{{ __('story.search_placeholder') }}"
                       class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm text-gray-900 dark:text-white placeholder-gray-400">
            </div>
            <div class="w-full md:w-64">
                <label class="block text-xs font-medium mb-1 pa-muted">{{ __('story.filter_project') }}</label>
                <select x-model="projectId" @change="fetchData(1)"
                        class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm text-gray-900 dark:text-white">
                    <option value="">{{ __('story.filter_all') }}</option>
                    <template x-for="p in projects" :key="p.id">
                        <option :value="p.id" x-text="p.name"></option>
                    </template>
                    <option value="none" x-show="hasNoProject">{{ __('story.filter_none') }}</option>
                </select>
            </div>
            <button type="button" @click="resetFilter()"
                    class="w-full md:w-auto px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 pa-text text-sm font-medium hover:bg-gray-100 dark:hover:bg-navy-800 transition">{{ __('story.reset') }}</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-navy-950 border-b pa-border">
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('story.table_no') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('story.table_file') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider text-center">{{ __('story.table_count') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider text-center">{{ __('story.table_action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-navy-800">
                    <template x-if="isLoading">
                        <tr><td colspan="4" class="text-center py-8 pa-muted">{{ __('story.loading') }}</td></tr>
                    </template>
                    <template x-if="!isLoading && items.length === 0">
                        <tr><td colspan="4" class="text-center py-8 pa-muted">{{ __('story.empty') }}</td></tr>
                    </template>
                    <template x-for="(item, index) in items" :key="item.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-navy-800/50 transition-colors">
                            <td class="py-3 px-4 text-sm pa-muted" x-text="(currentPage - 1) * 10 + index + 1"></td>
                            <td class="py-3 px-4">
                                <p class="text-sm font-semibold pa-text" x-text="item.title"></p>
                                <p class="text-xs pa-muted mt-0.5" x-text="'{{ __('story.project_prefix') }} ' + (item.project_name || '{{ __('story.filter_none') }}')"></p>
                                <p class="text-xs pa-muted mt-0.5" x-text="'{{ __('story.extracted_at') }} ' + (item.extracted_at || '-')"></p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200" x-text="item.us_count + ' {{ __('story.us_count_suffix') }}'"></span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="openDetail(item.id)" class="p-1.5 text-navy-600 hover:bg-navy-100 dark:text-navy-400 dark:hover:bg-navy-800 rounded-lg transition" title="{{ __('story.detail') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    <button @click="exportPdf(item.id)" class="p-1.5 text-blue-600 hover:bg-blue-100 dark:text-blue-400 dark:hover:bg-blue-900/30 rounded-lg transition" title="{{ __('story.export_pdf') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </button>

                                    <button @click="confirmDelete(item.id)" class="p-1.5 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/30 rounded-lg transition" title="{{ __('story.delete') }}">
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
        <div class="px-6 py-4 border-t pa-border bg-gray-50 dark:bg-navy-950 flex items-center justify-between">
            <span class="text-sm pa-muted" x-text="pageInfo()"></span>
            <div class="flex gap-2">
                <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="pa-text px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">{{ __('story.prev') }}</button>
                <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="pa-text px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">{{ __('story.next') }}</button>
            </div>
        </div>
    </div>
</div>

{{-- ═════════════ MODAL DETAIL ═════════════ --}}
<div x-data="modalDetail()" x-show="isOpen" x-cloak
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
     @keydown.escape.window="close()">
    <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200 dark:border-navy-800" @click.outside="close()">
        <div class="px-6 py-4 border-b pa-border flex justify-between items-center">
            <h3 class="text-lg font-bold pa-text" x-text="title"></h3>
            <button @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">✕</button>
        </div>
        <div class="p-6 overflow-y-auto flex-1 space-y-6">
            <template x-if="isLoading"><p class="text-center pa-muted">{{ __('story.modal_loading') }}</p></template>
            <template x-for="(us, idx) in userStories" :key="idx">
                <div class="p-4 border pa-border rounded-xl bg-gray-50 dark:bg-navy-950/50 space-y-4">
                    <div>
                        <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2" x-text="us.id + ': ' + us.title"></h4>
                        <p class="text-sm pa-muted leading-relaxed whitespace-pre-wrap" x-text="'{{ __('story.modal_sebagai') }} ' + us.role + ', {{ __('story.modal_saya_ingin') }} ' + us.goal + ', {{ __('story.modal_agar') }} ' + us.motivation"></p>
                    </div>

                    <div>
                        <span class="font-semibold text-xs pa-muted block mb-1">{{ __('story.modal_concern') }}</span>
                        <ul class="list-disc pl-5 text-sm pa-muted space-y-1">
                            <template x-for="c in us.concerns"><li x-text="c" class="whitespace-pre-wrap leading-relaxed"></li></template>
                        </ul>
                    </div>

                    <div>
                        <span class="font-semibold text-xs pa-muted block mb-1">{{ __('story.modal_ac') }}</span>
                        <ul class="list-decimal pl-5 text-sm pa-muted space-y-1">
                            <template x-for="ac in us.acceptance_criteria">
                                <li x-text="'{{ __('story.modal_given') }} ' + ac.given + ', {{ __('story.modal_when') }} ' + ac.when + ', {{ __('story.modal_then') }} ' + ac.then" class="whitespace-pre-wrap leading-relaxed"></li>
                            </template>
                        </ul>
                    </div>

                    <template x-if="us.source">
                        <div class="pt-3 border-t pa-border">
                            <span class="font-semibold text-xs pa-muted block mb-2">{{ __('story.modal_source') }}</span>

                            <div class="space-y-3 pl-4 border-l-2 border-gray-300 dark:border-navy-700">
                                <template x-for="(p, i) in fmtParas(us.source.question)" :key="'q'+i">
                                    <p class="text-sm italic pa-muted leading-relaxed whitespace-pre-line" x-text="p"></p>
                                </template>
                            </div>

                            <template x-if="evidenceGroups(us).length">
                                <div class="mt-4">
                                    <span class="font-semibold text-xs pa-muted block mb-2">{{ __('story.modal_evidence') }}</span>
                                    <div class="space-y-3">
                                        <template x-for="(g, gi) in evidenceGroups(us)" :key="'g'+gi">
                                            <div>
                                                <p class="text-sm font-medium text-navy-700 dark:text-navy-300 break-words" x-text="g.title"></p>
                                                <ol x-show="g.items.length" class="list-decimal pl-6 mt-1 space-y-0.5 text-xs pa-muted marker:font-semibold">
                                                    <template x-for="(it, ii) in g.items" :key="'i'+ii"><li x-text="it"></li></template>
                                                </ol>
                                                <p x-show="g.snippet" class="text-xs italic pa-muted mt-1 whitespace-pre-line" x-text="g.snippet"></p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>


<script>
    // Hardcoded translations (safe, no Blade parsing)
    const __storyI18n = (document.documentElement.lang === 'en') ? {
        serverError:   'Server Error',
        checkLog:      'Check the Laravel log or make sure FastAPI is running on port 5000.',
        errorExtract:  'Failed to extract',
        deleteConfirm: 'Are you sure you want to delete all user stories from this transcript?',
        deleteFailed:  'Failed to delete data.',
        deleted:       'Deleted successfully.',
        pageInfoTpl:   'Showing page :current of :last',
    } : {
        serverError:   'Kesalahan Server',
        checkLog:      'Cek log Laravel atau pastikan FastAPI berjalan di port 5000.',
        errorExtract:  'Gagal mengekstrak',
        deleteConfirm: 'Yakin ingin menghapus semua user story dari transkrip ini?',
        deleteFailed:  'Gagal menghapus data.',
        deleted:       'Berhasil dihapus.',
        pageInfoTpl:   'Menampilkan halaman :current dari :last',
    };


    function normText(s) {
        return String(s || '').replace(/\r/g, '').replace(/[\u00a0\u2007\u202f]/g, ' ').trim();
    }

    function fmtParas(text, max = 320) {
        const t = normText(text);
        if (!t) return [];
        const out = [];
        for (const block of t.split(/\n\s*\n/).map(s => s.trim()).filter(Boolean)) {
            const flat = block.replace(/\s*\n\s*/g, ' ');
            if (flat.length <= max) { out.push(block); continue; }
            const sentences = flat.match(/[^.!?]+(?:[.!?]+["”’)]*|$)\s*/g) || [flat];
            let cur = '';
            for (const s of sentences) {
                if (cur && (cur + s).length > max) { out.push(cur.trim()); cur = ''; }
                cur += s;
            }
            if (cur.trim()) out.push(cur.trim());
        }
        return out;
    }

    function parseAnswer(text) {
        let t = normText(text);
        let note = '', groups = [];
        const nm = t.match(/\[Note\]\s*([\s\S]*)$/i);
        if (nm) { note = nm[1].trim(); t = t.slice(0, nm.index).trim(); }
        let body = t, evText = '';
        const ei = t.search(/\[Evidence\]/i);
        if (ei >= 0) {
            body = t.slice(0, ei).trim();
            evText = t.slice(ei).replace(/^\[Evidence\]\s*/i, '').replace(/^Evidence Sources:\s*/i, '');
        }
        groups = evText.split(/\[Doc\]\s*/i).map(s => s.trim()).filter(Boolean).map(seg => {
            const re = /(\d+)\.\s*Page\s*(\d+)\s*,\s*Chunk:?\s*(\d+)\s*,\s*Similarity:?\s*([\d.]+)/gi;
            const items = [];
            let m, first = -1;
            while ((m = re.exec(seg))) {
                if (first < 0) first = m.index;
                items.push('Hal ' + m[2] + ' · Chunk ' + m[3] + ' · Sim ' + m[4]);
            }
            return { title: (first >= 0 ? seg.slice(0, first) : seg).trim(), items, snippet: '' };
        });
        return { body, groups, note };
    }

    function fmtEvidence(src) {
        if (!src) return [];
        if (typeof src === 'string') {
            try {
                const j = JSON.parse(src);
                if (j && typeof j === 'object') return fmtEvidence(j);
            } catch (_) {}
            return src.split(/\n+|;\s+|\s+(?=\(?\d+[.)]\s)/).map(s => s.replace(/^\(?\d+[.)]\s*/, '').trim()).filter(Boolean).map(s => ({ title: s, meta: '', snippet: '' }));
        }
        if (!Array.isArray(src)) src = [src];
        return src.map(ev => {
            if (typeof ev === 'string') return { title: ev, meta: '', snippet: '' };
            const meta = [];
            if (ev.page_number != null) meta.push('Hal ' + ev.page_number);
            if (ev.chunk_index != null) meta.push('Chunk ' + ev.chunk_index);
            if (typeof ev.similarity === 'number') meta.push('Sim ' + ev.similarity.toFixed(4));
            const snippet = ev.text || ev.content || ev.chunk_text || ev.chunk || '';
            return {
                title: ev.filename || ev.source || ev.title || 'Dokumen',
                meta: meta.join(' · '),
                snippet: String(snippet).trim().slice(0, 400),
            };
        });
    }

    function evidenceOf(us) {
        const s = us && us.source;
        return fmtEvidence(s && (s.retrieved_chunks || s.evidence || s.evidences));
    }

    function evidenceGroups(us) {
        const p = parseAnswer(us && us.source && us.source.answer);
        if (p.groups.length) return p.groups;
        return evidenceOf(us).map(ev => ({ title: ev.title, items: ev.meta ? [ev.meta] : [], snippet: ev.snippet }));
    }

    function uploadForm() {
        return {
            isUploading: false, message: '', isError: false, sessionId: '',
            sessions: [],
            init() {
                fetch('{{ route("userstory.data") }}?per_page=1000')
                    .then(r => r.json()).then(d => this.sessions = d.data);
            },
            async submitUpload() {
                this.isUploading = true; this.message = '';
                const formData = new FormData();
                formData.append('file', this.$refs.fileInput.files[0]);
                formData.append('session_id', this.sessionId);
                try {
                    const res = await fetch('{{ route("userstory.generate") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                        body: formData
                    });

                    let data;
                    try {
                        data = await res.json();
                    } catch (err) {
                        throw new Error(__storyI18n.serverError + ' (HTTP ' + res.status + '). ' + __storyI18n.checkLog);
                    }

                    if (!res.ok) throw new Error(data.message || __storyI18n.errorExtract);
                    this.message = data.message; this.isError = false;
                    this.$refs.fileInput.value = ''; this.sessionId = '';
                    window.dispatchEvent(new CustomEvent('refresh-table'));
                } catch (e) {
                    this.message = e.message; this.isError = true;
                } finally { this.isUploading = false; }
            }
        }
    }

    function dataTable() {
        return {
            items: [], currentPage: 1, lastPage: 1, isLoading: true,
            search: '', projectId: '', projects: [], hasNoProject: false,
            resetFilter() { this.search = ''; this.projectId = ''; this.fetchData(1); },
            pageInfo() {
                return __storyI18n.pageInfoTpl
                    .replace(':current', this.currentPage)
                    .replace(':last', this.lastPage);
            },
            fetchData(page) {
                this.isLoading = true;
                let url = `{{ route("userstory.data") }}?page=${page}`;
                if (this.search) url += `&search=${encodeURIComponent(this.search)}`;
                if (this.projectId) url += `&project_id=${encodeURIComponent(this.projectId)}`;
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(async r => {
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.json();
                    })
                    .then(d => {
                        this.items = d.data; this.currentPage = d.current_page; this.lastPage = d.last_page;
                        this.projects = d.projects || []; this.hasNoProject = !!d.has_no_project;
                    })
                    .catch(err => console.error(err))
                    .finally(() => this.isLoading = false);
            },

            /* Hapus: modal konfirmasi web + toast (menggantikan confirm/alert browser) */
            async confirmDelete(id) {
                if (!(await paConfirm({ message: __storyI18n.deleteConfirm }))) return;

                fetch(`/userstory/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    }
                })
                .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                .then(() => {
                    this.items = this.items.filter(item => item.id !== id);
                    if (this.items.length === 0 && this.currentPage > 1) {
                        this.fetchData(this.currentPage - 1);
                    }
                    paToast(__storyI18n.deleted, 'success');
                })
                .catch(() => paToast(__storyI18n.deleteFailed, 'error'));
            },

            openDetail(id) {
                window.dispatchEvent(new CustomEvent('open-modal'));
                window.dispatchEvent(new CustomEvent('open-detail', { detail: id }));
            },
            exportPdf(id) {
                window.location.href = `/userstory/${id}/export-pdf`;
            },
            init() {
                window.addEventListener('refresh-table', () => this.fetchData(1));
            }
        }
    }

    function modalDetail() {
        return {
            isOpen: false, isLoading: false, title: '', userStories: [],
            init() {
                window.addEventListener('open-detail', async (e) => {
                    this.isOpen = true; this.isLoading = true;
                    const res = await fetch(`/userstory/${e.detail}/details`);
                    const data = await res.json();
                    this.title = data.session_title; this.userStories = data.user_stories;
                    this.isLoading = false;
                });
            },
            close() {
                this.isOpen = false;
                window.dispatchEvent(new CustomEvent('close-modal'));
            }
        }
    }
</script>
@endsection