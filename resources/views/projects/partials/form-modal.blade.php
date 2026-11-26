{{-- Modal buat / ubah project. Dipakai di projects.index dan projects.show.
     Buka dengan:  window.dispatchEvent(new CustomEvent('open-project-form', { detail: { project: {id,name,description} } }))
     (tanpa project = mode buat). Setelah tersimpan: event 'project-saved'. --}}
<div x-data="projectForm()" x-show="isOpen" x-cloak x-transition.opacity
     class="fixed inset-0 z-[9998] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
     @keydown.escape.window="close()">
    <div class="pa-surface border pa-border rounded-2xl shadow-2xl w-full max-w-md p-6" @click.outside="close()">
        <h3 class="text-lg font-display font-bold pa-text mb-4"
            x-text="mode === 'edit' ? PF.t.edit_title : PF.t.create_title"></h3>

        <label class="block text-sm font-medium pa-text mb-1.5">{{ __('projects.field_name') }} <span class="text-red-500">*</span></label>
        <input type="text" maxlength="255" x-model="form.name" x-ref="name"
               @keydown.enter.prevent="submit()"
               class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm mb-4 focus:ring-2 focus:ring-navy-500 focus:outline-none">

        <label class="block text-sm font-medium pa-text mb-1.5">{{ __('projects.field_description') }}</label>
        <textarea rows="3" maxlength="1000" x-model="form.description"
                  class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm resize-none focus:ring-2 focus:ring-navy-500 focus:outline-none"></textarea>

        <p x-show="errorMsg" x-cloak class="text-sm text-red-500 mt-3" x-text="errorMsg"></p>

        <div class="flex justify-end gap-2 mt-6">
            <button type="button" @click="close()" :disabled="isSaving"
                    class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] disabled:opacity-50">{{ __('projects.cancel') }}</button>
            <button type="button" @click="submit()" :disabled="isSaving"
                    class="px-5 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-50"
                    x-text="isSaving ? PF.t.saving : PF.t.save"></button>
        </div>
    </div>
</div>

<script type="application/json" id="project-form-cfg">
{!! json_encode([
    'urls' => [
        'store'  => route('projects.store'),
        'update' => route('projects.update', '__ID__'),
    ],
    't' => [
        'create_title'  => __('projects.create_title'),
        'edit_title'    => __('projects.edit_title'),
        'save'          => __('projects.save'),
        'saving'        => __('projects.saving'),
        'name_required' => __('projects.name_required'),
        'save_failed'   => __('projects.save_failed'),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const PF = JSON.parse(document.getElementById('project-form-cfg').textContent);

    function projectForm() {
        return {
            isOpen: false, isSaving: false, errorMsg: '',
            mode: 'create', id: null,
            form: { name: '', description: '' },

            init() {
                window.addEventListener('open-project-form', (e) => {
                    const p = e.detail && e.detail.project ? e.detail.project : null;
                    this.mode = p ? 'edit' : 'create';
                    this.id = p ? p.id : null;
                    this.form = { name: p ? (p.name || '') : '', description: p ? (p.description || '') : '' };
                    this.errorMsg = '';
                    this.isOpen = true;
                    this.$nextTick(() => this.$refs.name && this.$refs.name.focus());
                });
            },

            close() { if (!this.isSaving) this.isOpen = false; },

            async submit() {
                if (this.isSaving) return;
                const name = this.form.name.trim();
                if (!name) { this.errorMsg = PF.t.name_required; return; }

                this.isSaving = true;
                this.errorMsg = '';
                const edit = this.mode === 'edit';

                try {
                    const res = await fetch(edit ? PF.urls.update.replace('__ID__', this.id) : PF.urls.store, {
                        method: edit ? 'PATCH' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({ name, description: this.form.description.trim() || null }),
                    });
                    const d = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const first = d.errors ? Object.values(d.errors)[0][0] : null;
                        throw new Error(first || d.message || PF.t.save_failed);
                    }

                    this.isOpen = false;
                    window.dispatchEvent(new CustomEvent('project-saved', { detail: { mode: this.mode, project: d.project } }));
                    if (window.paToast) paToast(d.message || '', 'success');
                } catch (e) {
                    this.errorMsg = e.message;
                } finally {
                    this.isSaving = false;
                }
            },
        };
    }
</script>