@extends('layouts.admin')

@section('page-title', __('admin.metric_log.title'))

@section('content')
<div class="space-y-6" x-data="metricLogTable()" x-init="fetchData(1)">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-navy-900 dark:text-white">{{ __('admin.metric_log.title') }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('admin.metric_log.subtitle') }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl p-6 shadow-lg">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.metric_log.search_label') }}</label>
                <input type="text" x-model="filters.search" @input.debounce.500ms="fetchData(1)"
                       placeholder="{{ __('admin.metric_log.search_placeholder') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-2 focus:ring-navy-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.metric_log.date_from') }}</label>
                <input type="date" x-model="filters.date_from" @change="fetchData(1)"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:ring-2 focus:ring-navy-500 [color-scheme:light]">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5 text-gray-700">{{ __('admin.metric_log.date_to') }}</label>
                <input type="date" x-model="filters.date_to" @change="fetchData(1)"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:ring-2 focus:ring-navy-500 [color-scheme:light]">
            </div>
            <div class="flex items-end">
                <button @click="resetFilters()"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-medium hover:bg-gray-100 transition">
                    {{ __('admin.metric_log.reset') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.metric_log.col_session') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.metric_log.col_user') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">{{ __('admin.metric_log.col_topology') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">{{ __('admin.metric_log.col_turns') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">{{ __('admin.metric_log.col_tokens_in') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">{{ __('admin.metric_log.col_tokens_out') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">{{ __('admin.metric_log.col_avg_latency') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">{{ __('admin.metric_log.col_cost') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.metric_log.col_logged_at') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">{{ __('admin.metric_log.col_action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <template x-if="isLoading">
                        <tr><td colspan="11" class="text-center py-8 text-gray-500">{{ __('admin.metric_log.loading') }}</td></tr>
                    </template>
                    <template x-if="!isLoading && items.length === 0">
                        <tr><td colspan="11" class="text-center py-8 text-gray-500">{{ __('admin.metric_log.empty') }}</td></tr>
                    </template>
                    <template x-for="(item, idx) in items" :key="item.session_id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 text-sm text-gray-600" x-text="(currentPage - 1) * 15 + idx + 1"></td>
                            <td class="py-3 px-4">
                                <p class="text-sm font-semibold text-navy-900" x-text="item.session_title || ('Session #' + item.session_id)"></p>
                                <p class="text-xs text-gray-500 mt-0.5" x-text="'ID: ' + item.session_id"></p>
                            </td>
                            <td class="py-3 px-4">
                                <p class="text-sm text-gray-700" x-text="item.user_name"></p>
                                <p class="text-xs text-gray-500" x-text="item.user_email"></p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-semibold bg-navy-100 text-navy-800" x-text="(item.topology || '').toUpperCase()"></span>
                            </td>
                            <td class="py-3 px-4 text-right text-sm text-gray-700" x-text="item.total_turns"></td>
                            <td class="py-3 px-4 text-right text-sm text-gray-700" x-text="Number(item.total_input_tokens || 0).toLocaleString()"></td>
                            <td class="py-3 px-4 text-right text-sm text-gray-700" x-text="Number(item.total_output_tokens || 0).toLocaleString()"></td>
                            <td class="py-3 px-4 text-right text-sm text-gray-700" x-text="Number(item.avg_latency_per_turn || 0).toFixed(2) + 's'"></td>
                            <td class="py-3 px-4 text-right text-sm text-gray-700" x-text="'$' + Number(item.total_cost_usd || 0).toFixed(6)"></td>
                            <td class="py-3 px-4 text-sm text-gray-600" x-text="formatDate(item.log_updated_at)"></td>
                            <td class="py-3 px-4 text-center">
                                <a :href="downloadUrl(item.session_id)"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-navy-600 hover:bg-navy-700 text-white transition"
                                   title="{{ __('admin.metric_log.download') }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    {{ __('admin.metric_log.download') }}
                                </a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
            <span class="text-sm text-gray-500" x-text="pageInfo()"></span>
            <div class="flex gap-2">
                <button @click="fetchData(currentPage - 1)" :disabled="currentPage === 1"
                        class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">
                    {{ __('admin.metric_log.prev') }}
                </button>
                <button @click="fetchData(currentPage + 1)" :disabled="currentPage === lastPage"
                        class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 disabled:opacity-50 hover:bg-gray-100 transition">
                    {{ __('admin.metric_log.next') }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Konfigurasi untuk JavaScript (JSON agar tidak ada sintaks Blade di dalam blok JS) --}}
<script type="application/json" id="metric-config">
{!! json_encode([
    'page_info'    => __('admin.metric_log.page_info'),
    'data_url'     => route('admin.metric-logs.data'),
    'download_url' => route('admin.metric-logs.download', '__ID__'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const METRIC_CFG = JSON.parse(document.getElementById('metric-config').textContent);

    function metricLogTable() {
        return {
            items: [],
            currentPage: 1,
            lastPage: 1,
            total: 0,
            isLoading: true,
            filters: { search: '', date_from: '', date_to: '' },

            pageInfo() {
                return METRIC_CFG.page_info
                    .replace(':current', this.currentPage)
                    .replace(':last', this.lastPage)
                    .replace(':total', this.total);
            },

            downloadUrl(id) {
                return METRIC_CFG.download_url.replace('__ID__', id);
            },

            formatDate(iso) {
                if (!iso) return '-';
                const d = new Date(iso);
                if (isNaN(d)) return iso;
                const pad = n => String(n).padStart(2, '0');
                return `${pad(d.getDate())} ${d.toLocaleString('en', { month: 'short' })} ${d.getFullYear()}, ${pad(d.getHours())}:${pad(d.getMinutes())}`;
            },

            async fetchData(page) {
                this.isLoading = true;
                const params = new URLSearchParams({ page });
                if (this.filters.search)    params.append('search', this.filters.search);
                if (this.filters.date_from) params.append('date_from', this.filters.date_from);
                if (this.filters.date_to)   params.append('date_to', this.filters.date_to);

                try {
                    const res = await fetch(METRIC_CFG.data_url + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const d = await res.json();
                    this.items = d.data || [];
                    this.currentPage = d.current_page || 1;
                    this.lastPage = d.last_page || 1;
                    this.total = d.total || 0;
                } catch (e) {
                    console.error(e);
                    this.items = [];
                } finally {
                    this.isLoading = false;
                }
            },

            resetFilters() {
                this.filters = { search: '', date_from: '', date_to: '' };
                this.fetchData(1);
            },
        };
    }
</script>
@endsection