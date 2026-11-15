@extends('layouts.landing')

@section('title', 'User Story Generator — PAIRE')
@php $useNetworkBg = true; @endphp

@section('content')
    <div class="flex-1 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-display font-bold pa-text mb-2">User Story Generator</h1>
                <p class="pa-muted">Ekstrak kebutuhan dari transkrip wawancara menjadi user story yang terukur.</p>
            </div>

            {{-- ═════════════ UPLOAD SECTION ═════════════ --}}
            <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-3xl shadow-xl p-6 sm:p-8 mb-8"
                 x-data="uploadForm()">
                
                <h2 class="text-lg font-semibold pa-text mb-4">Upload Transkrip Percakapan Baru</h2>
                
                <form @submit.prevent="submitUpload" class="flex flex-col sm:flex-row items-start gap-4">
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Pilih File PDF Transkrip</label>
                        <input type="file" x-ref="fileInput" accept=".pdf" required
                               class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm text-gray-900 dark:text-white file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-navy-100 file:text-navy-700 hover:file:bg-navy-200 dark:file:bg-navy-800 dark:file:text-navy-300 transition">
                    </div>
                    
                    <div class="w-full sm:w-auto pt-0 sm:pt-7">
                        <button type="submit" :disabled="isUploading"
                                class="w-full sm:w-auto px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md disabled:opacity-50 flex items-center justify-center gap-2">
                            <svg x-show="isUploading" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="isUploading ? 'Mengekstrak...' : 'Ekstrak User Story'"></span>
                        </button>
                    </div>
                </form>

                <p class="text-xs text-gray-500 mt-2">
                    Upload file transkrip PDF yang sudah Anda ekspor dari halaman chat. Sistem akan otomatis mendeteksi Session ID dari PDF.
                </p>
                <div x-show="message" x-cloak class="mt-4 p-3 rounded-xl text-sm" :class="isError ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700'" x-text="message"></div>
            </div>

            {{-- ═════════════ TABEL LIST ═════════════ --}}
            <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-3xl shadow-xl overflow-hidden"
                 x-data="dataTable()" x-init="fetchData(1)">
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-navy-950 border-b border-gray-200 dark:border-navy-800">
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">File Ekstrak Transkrip Percakapan</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Jumlah User Story</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-navy-800">
                            <template x-if="isLoading">
                                <tr><td colspan="4" class="text-center py-8 text-gray-500">Memuat data...</td></tr>
                            </template>
                            <template x-if="!isLoading && items.length === 0">
                                <tr><td colspan="4" class="text-center py-8 text-gray-500">Belum ada transkrip yang diekstrak.</td></tr>
                            </template>
                            <template x-for="(item, index) in items" :key="item.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-navy-800/50 transition-colors">
                                    <td class="py-4 px-6 text-sm text-gray-700 dark:text-gray-300" x-text="(currentPage - 1) * 10 + index + 1"></td>
                                    <td class="py-4 px-6">
                                        <p class="text-sm font-semibold text-navy-900 dark:text-white" x-text="item.title"></p>
                                        <p class="text-xs text-gray-500 mt-0.5" x-text="'Diekstrak pada: ' + item.created_at"></p>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200" x-text="item.us_count + ' US'"></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Detail --}}
                                            <button @click="openDetail(item.id)" class="p-1.5 text-navy-600 hover:bg-navy-100 dark:text-navy-400 dark:hover:bg-navy-800 rounded-lg transition" title="Lihat Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </button>
                                            
                                            {{-- Nilai --}}
                                            <button @click="openEvaluate(item.id)" class="p-1.5 text-emerald-600 hover:bg-emerald-100 dark:text-emerald-400 dark:hover:bg-emerald-900/30 rounded-lg transition" title="Nilai">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                            </button>
                                            
                                            {{-- Export PDF --}}
                                            <button @click="exportPdf(item.id)" class="p-1.5 text-blue-600 hover:bg-blue-100 dark:text-blue-400 dark:hover:bg-blue-900/30 rounded-lg transition" title="Export PDF">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                            </button>

                                            {{-- Hapus --}}
                                            <button @click="confirmDelete(item.id)" class="p-1.5 text-red-600 hover:bg-red-100 dark:text-red-400 dark:hover:bg-red-900/30 rounded-lg transition" title="Hapus">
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
                <div class="px-6 py-4 border-t border-gray-200 dark:border-navy-800 bg-gray-50 dark:bg-navy-950 flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400" x-text="'Menampilkan halaman ' + currentPage + ' dari ' + lastPage"></span>
                    <div class="flex gap-2">
                        <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">Sebelumnya</button>
                        <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage" class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-navy-700 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-navy-800 transition">Selanjutnya</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        /* ───────────── Helper format tampilan ───────────── */

        function normText(s) {
            return String(s || '').replace(/\r/g, '').replace(/[\u00a0\u2007\u202f]/g, ' ').trim();
        }

        /* Pecah teks panjang menjadi paragraf (per ~320 karakter, dipotong di akhir kalimat) */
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

        /* Pisahkan jawaban dari blok "[Evidence] ... [Note] ..." yang menempel di ujungnya */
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

        /* Normalisasi evidence terstruktur menjadi [{ title, meta, snippet }] */
        function fmtEvidence(src) {
            if (!src) return [];

            if (typeof src === 'string') {
                try {
                    const j = JSON.parse(src);
                    if (j && typeof j === 'object') return fmtEvidence(j);
                } catch (_) {}
                return src
                    .split(/\n+|;\s+|\s+(?=\(?\d+[.)]\s)/)
                    .map(s => s.replace(/^\(?\d+[.)]\s*/, '').trim())
                    .filter(Boolean)
                    .map(s => ({ title: s, meta: '', snippet: '' }));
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

        /* Evidence dari field terstruktur user story */
        function evidenceOf(us) {
            const s = us && us.source;
            return fmtEvidence(s && (s.retrieved_chunks || s.evidence || s.evidences));
        }

        /* Evidence per dokumen: dari teks jawaban; jika tidak ada, dari field retrieved_chunks */
        function evidenceGroups(us) {
            const p = parseAnswer(us && us.source && us.source.answer);
            if (p.groups.length) return p.groups;
            return evidenceOf(us).map(ev => ({ title: ev.title, items: ev.meta ? [ev.meta] : [], snippet: ev.snippet }));
        }

        /* ───────────── Komponen Alpine ───────────── */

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
                            throw new Error('Server Error (HTTP ' + res.status + '). Cek log Laravel atau pastikan FastAPI berjalan di port 5000.');
                        }

                        if (!res.ok) throw new Error(data.message || 'Gagal mengekstrak');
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
                fetchData(page) {
                    this.isLoading = true;
                    fetch(`{{ route("userstory.data") }}?page=${page}`)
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
                confirmDelete(id) {
                    if(confirm('Yakin ingin menghapus semua user story dari transkrip ini?')) {
                        fetch(`/userstory/${id}`, { 
                            method: 'DELETE', 
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                        })
                        .then(r => r.json())
                        .then(() => {
                            this.items = this.items.filter(item => item.id !== id);
                            if(this.items.length === 0 && this.currentPage > 1) {
                                this.fetchData(this.currentPage - 1);
                            }
                        })
                        .catch(() => alert('Gagal menghapus data.'));
                    }
                },
                openDetail(id) {
                    window.dispatchEvent(new CustomEvent('open-modal'));
                    window.dispatchEvent(new CustomEvent('open-detail', { detail: id }));
                },
                openEvaluate(id) {
                    window.dispatchEvent(new CustomEvent('open-modal'));
                    window.dispatchEvent(new CustomEvent('open-evaluate', { detail: id }));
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

        function modalEvaluate() {
            return {
                isOpen: false, listUs: [], selectedUs: '', sessionId: '', isSaving: false, currentUs: null,
                form: { rubric_b: {}, notes: '' },
                init() {
                    window.addEventListener('open-evaluate', async (e) => {
                        this.isOpen = true; this.sessionId = e.detail;
                        const res = await fetch(`/userstory/${e.detail}/details`);
                        const data = await res.json();
                        this.listUs = data.user_stories;
                    });
                },
                close() {
                    this.isOpen = false;
                    this.selectedUs = '';
                    this.currentUs = null;
                    window.dispatchEvent(new CustomEvent('close-modal'));
                },
                loadForm() {
                    this.form = { rubric_b: {}, notes: '' };
                    this.currentUs = this.listUs.find(u => u.id === this.selectedUs);
                },
                async saveScore() {
                    this.isSaving = true;
                    try {
                        const res = await fetch(`/userstory/${this.sessionId}/evaluate`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ user_story_id: this.selectedUs, ...this.form })
                        });
                        if(!res.ok) throw new Error('Gagal menyimpan');
                        alert('Penilaian disimpan!');
                        this.close();
                    } catch(e) { alert(e.message); }
                    finally { this.isSaving = false; }
                }
            }
        }
    </script>
@endsection

{{-- ═════════════ MODAL (DI LUAR SECTION KONTEN) ═════════════ --}}
@push('modals')
    {{-- MODAL DETAIL USER STORY --}}
    <div x-data="modalDetail()" x-show="isOpen" x-cloak 
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" 
         @keydown.escape.window="close()">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200 dark:border-navy-800" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-navy-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="title"></h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-6">
                <template x-if="isLoading"><p class="text-center text-gray-500">Memuat user story...</p></template>
                <template x-for="(us, idx) in userStories" :key="idx">
                    <div class="p-4 border border-gray-200 dark:border-navy-800 rounded-xl bg-gray-50 dark:bg-navy-950/50 space-y-4">
                        <div>
                            <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2" x-text="us.id + ': ' + us.title"></h4>
                            <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap" x-text="'Sebagai ' + us.role + ', saya ingin ' + us.goal + ', agar ' + us.motivation"></p>
                        </div>
                        
                        {{-- Concern --}}
                        <div>
                            <span class="font-semibold text-xs text-gray-500 block mb-1">Concern:</span>
                            <ul class="list-disc pl-5 text-sm text-gray-700 dark:text-gray-300 space-y-1">
                                <template x-for="c in us.concerns"><li x-text="c" class="whitespace-pre-wrap leading-relaxed"></li></template>
                            </ul>
                        </div>

                        {{-- Kriteria Penerimaan --}}
                        <div>
                            <span class="font-semibold text-xs text-gray-500 block mb-1">Kriteria Penerimaan:</span>
                            <ul class="list-decimal pl-5 text-sm text-gray-700 dark:text-gray-300 space-y-1">
                                <template x-for="ac in us.acceptance_criteria">
                                    <li x-text="'Given ' + ac.given + ', When ' + ac.when + ', Then ' + ac.then" class="whitespace-pre-wrap leading-relaxed"></li>
                                </template>
                            </ul>
                        </div>

                        {{-- Sumber Q&A + Evidence --}}
                        <template x-if="us.source">
                            <div class="pt-3 border-t border-gray-200 dark:border-navy-800">
                                <span class="font-semibold text-xs text-gray-500 block mb-2">Sumber Q&A Asal:</span>

                                <div class="space-y-3 pl-4 border-l-2 border-gray-300 dark:border-navy-700">
                                    <template x-for="(p, i) in fmtParas(us.source.question)" :key="'q'+i">
                                        <p class="text-sm italic text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line" x-text="p"></p>
                                    </template>
                                </div>

                                <template x-if="evidenceGroups(us).length">
                                    <div class="mt-4">
                                        <span class="font-semibold text-xs text-gray-500 block mb-2">Evidence Digunakan:</span>
                                        <div class="space-y-3">
                                            <template x-for="(g, gi) in evidenceGroups(us)" :key="'g'+gi">
                                                <div>
                                                    <p class="text-sm font-medium text-navy-700 dark:text-navy-300 break-words" x-text="g.title"></p>
                                                    <ol x-show="g.items.length" class="list-decimal pl-6 mt-1 space-y-0.5 text-xs text-gray-600 dark:text-gray-400 marker:font-semibold">
                                                        <template x-for="(it, ii) in g.items" :key="'i'+ii"><li x-text="it"></li></template>
                                                    </ol>
                                                    <p x-show="g.snippet" class="text-xs italic text-gray-600 dark:text-gray-400 mt-1 whitespace-pre-line" x-text="g.snippet"></p>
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

    {{-- MODAL PENILAIAN --}}
    <div x-data="modalEvaluate()" x-show="isOpen" x-cloak 
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" 
         @keydown.escape.window="close()">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-gray-200 dark:border-navy-800" @click.outside="close()">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-navy-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Penilaian Kualitas User Story</h3>
                <button @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white">✕</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1">
                
                <!-- Pilih User Story -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Pilih User Story yang ingin dinilai:</label>
                    <select x-model="selectedUs" @change="loadForm" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950">
                        <option value="">-- Pilih User Story --</option>
                        <template x-for="us in listUs" :key="us.id">
                            <option :value="us.id" x-text="us.id + ': ' + us.title"></option>
                        </template>
                    </select>
                </div>

                <!-- Info User Story & Sumber Q&A (hanya muncul jika US dipilih) -->
                <template x-if="selectedUs && currentUs">
                    <div class="mb-6 p-4 rounded-xl bg-gray-50 dark:bg-navy-950 border border-gray-200 dark:border-navy-800 space-y-4">
                        
                        {{-- User Story --}}
                        <div>
                            <h4 class="font-bold text-navy-700 dark:text-navy-300 mb-2" x-text="currentUs.id + ': ' + currentUs.title"></h4>
                            <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap" x-text="'Sebagai ' + currentUs.role + ', saya ingin ' + currentUs.goal + ', agar ' + currentUs.motivation"></p>
                        </div>
                        
                        {{-- Sumber Q&A (Traceability) --}}
                        <div class="pt-3 border-t border-gray-200 dark:border-navy-800">
                            <span class="font-semibold text-xs text-navy-600 dark:text-navy-400 uppercase tracking-wider block mb-3">Sumber Q&A Asal</span>

                            <div class="space-y-4">
                                <div>
                                    <span class="inline-block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Pertanyaan</span>
                                    <div class="space-y-3 pl-4 border-l-2 border-gray-300 dark:border-navy-700">
                                        <template x-for="(p, i) in fmtParas(currentUs.source?.question || 'Tidak ada')" :key="'q'+i">
                                            <p class="text-sm italic text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line" x-text="p"></p>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <span class="inline-block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Jawaban</span>
                                    <div class="space-y-3 pl-4 border-l-2 border-gray-300 dark:border-navy-700">
                                        <template x-for="(p, i) in fmtParas(parseAnswer(currentUs.source?.answer).body || 'Tidak ada')" :key="'a'+i">
                                            <p class="text-sm italic text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line" x-text="p"></p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Evidence: per dokumen, item bernomor --}}
                        <template x-if="evidenceGroups(currentUs).length">
                            <div class="pt-3 border-t border-gray-200 dark:border-navy-800">
                                <span class="font-semibold text-xs text-navy-600 dark:text-navy-400 uppercase tracking-wider block mb-3">Evidence Digunakan</span>
                                <div class="space-y-3">
                                    <template x-for="(g, gi) in evidenceGroups(currentUs)" :key="'g'+gi">
                                        <div>
                                            <p class="text-sm font-medium text-navy-700 dark:text-navy-300 break-words" x-text="g.title"></p>
                                            <ol x-show="g.items.length" class="list-decimal pl-6 mt-1 space-y-0.5 text-xs text-gray-600 dark:text-gray-400 marker:font-semibold">
                                                <template x-for="(it, ii) in g.items" :key="'i'+ii"><li x-text="it"></li></template>
                                            </ol>
                                            <p x-show="g.snippet" class="text-xs italic text-gray-600 dark:text-gray-400 mt-1 whitespace-pre-line" x-text="g.snippet"></p>
                                        </div>
                                    </template>
                                </div>

                                <p x-show="parseAnswer(currentUs.source?.answer).note" class="mt-3 text-xs text-gray-500">
                                    <span class="font-semibold">Catatan:</span>
                                    <span x-text="parseAnswer(currentUs.source?.answer).note"></span>
                                </p>
                            </div>
                        </template>

                    </div>
                </template>

                <!-- Form Penilaian Rubrik B -->
                <form x-show="selectedUs" @submit.prevent="saveScore" class="space-y-6">
                    <div class="space-y-4">
                        <h4 class="font-semibold text-emerald-700 dark:text-emerald-300 border-b pb-1">Penilaian Rubrik B (Kualitas User Story)</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-medium">Completeness (Kelengkapan)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.completeness" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-medium">Clarity (Kejelasan)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.clarity" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-medium">Specificity (Kekhususan)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.specificity" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-medium">Evidence Alignment (Kesesuaian Bukti)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.evidence_alignment" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-medium">Traceability (Ketertelusuran)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.traceability" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-medium">Non-Redundancy (Tidak Berulang)</label>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.non_redundancy" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm mt-1">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-medium text-red-600 dark:text-red-400">Ambiguity (Ambiguitas) - Skala Terbalik</label>
                                <p class="text-[10px] text-gray-500 mb-1">*1 = Sangat Jelas, 5 = Sangat Ambigu</p>
                                <input type="number" min="1" max="5" step="0.1" x-model="form.rubric_b.ambiguity" placeholder="1-5" class="w-full px-3 py-1.5 rounded-lg border text-sm">
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium">Catatan Tambahan (Opsional)</label>
                        <textarea x-model="form.notes" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-sm mt-1"></textarea>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" :disabled="isSaving" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md disabled:opacity-50">
                            <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Penilaian'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush