{{-- Modal konfirmasi + toast global. Dipakai lewat paConfirm() dan paToast(). --}}
<div id="pa-confirm" class="fixed inset-0 z-[10000] hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
     role="dialog" aria-modal="true" aria-labelledby="pa-confirm-title">
    <div id="pa-confirm-card"
         class="w-full max-w-sm rounded-2xl bg-white dark:bg-navy-900 border border-gray-200 dark:border-navy-800 shadow-2xl p-6 transition duration-150 scale-95 opacity-0">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </div>
            <div class="min-w-0">
                <h3 id="pa-confirm-title" class="text-base font-bold text-gray-900 dark:text-white"></h3>
                <p id="pa-confirm-msg" class="mt-1 text-sm text-gray-600 dark:text-gray-300 whitespace-pre-line break-words"></p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" id="pa-confirm-cancel"
                    class="px-4 py-2 rounded-xl text-sm font-semibold border border-gray-300 dark:border-navy-700 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-navy-800 transition"></button>
            <button type="button" id="pa-confirm-ok"
                    class="px-4 py-2 rounded-xl text-sm font-semibold bg-red-600 hover:bg-red-700 text-white shadow transition"></button>
        </div>
    </div>
</div>

<div id="pa-toasts" class="fixed bottom-4 right-4 z-[10001] flex flex-col gap-2 items-end pointer-events-none"></div>

<script type="application/json" id="pa-ui-i18n">
{!! json_encode([
    'title'   => __('ui.confirm_title'),
    'cancel'  => __('ui.cancel'),
    'delete'  => __('ui.delete'),
    'ok'      => __('ui.ok'),
    'deleted' => __('ui.deleted'),
    'failed'  => __('ui.failed'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
(function () {
    const L = JSON.parse(document.getElementById('pa-ui-i18n').textContent);
    window.PA_UI = L;

    const box = document.getElementById('pa-confirm');
    const card = document.getElementById('pa-confirm-card');
    const elTitle = document.getElementById('pa-confirm-title');
    const elMsg = document.getElementById('pa-confirm-msg');
    const btnOk = document.getElementById('pa-confirm-ok');
    const btnCancel = document.getElementById('pa-confirm-cancel');
    let resolver = null;

    function close(result) {
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { box.classList.add('hidden'); box.classList.remove('flex'); }, 150);
        document.removeEventListener('keydown', onKey);
        const r = resolver; resolver = null;
        if (r) r(result);
    }
    function onKey(e) {
        if (e.key === 'Escape') { e.preventDefault(); close(false); }
    }

    btnOk.addEventListener('click', () => close(true));
    btnCancel.addEventListener('click', () => close(false));
    box.addEventListener('click', (e) => { if (e.target === box) close(false); });

    /* paConfirm({ title?, message, confirmText?, cancelText? }) -> Promise<boolean> */
    window.paConfirm = function (opts) {
        opts = opts || {};
        if (resolver) { resolver(false); resolver = null; }

        elTitle.textContent = opts.title || L.title;
        elMsg.textContent = opts.message || '';
        btnOk.textContent = opts.confirmText || L.delete;
        btnCancel.textContent = opts.cancelText || L.cancel;

        box.classList.remove('hidden'); box.classList.add('flex');
        requestAnimationFrame(() => card.classList.remove('scale-95', 'opacity-0'));
        document.addEventListener('keydown', onKey);
        btnCancel.focus();

        return new Promise((resolve) => { resolver = resolve; });
    };

    /* paToast(pesan, 'success' | 'error' | 'info') */
    window.paToast = function (message, type) {
        const styles = {
            success: 'bg-emerald-600 text-white',
            error:   'bg-red-600 text-white',
            info:    'bg-navy-700 text-white',
        };
        const el = document.createElement('div');
        el.className = 'pointer-events-auto max-w-sm px-4 py-3 rounded-xl shadow-xl text-sm font-medium transition duration-200 translate-y-2 opacity-0 '
            + (styles[type] || styles.info);
        el.textContent = message;
        document.getElementById('pa-toasts').appendChild(el);
        requestAnimationFrame(() => el.classList.remove('translate-y-2', 'opacity-0'));
        setTimeout(() => {
            el.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => el.remove(), 220);
        }, 3500);
    };
})();
</script>