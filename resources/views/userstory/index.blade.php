<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">User Story Generator</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Path File (PDF/DOCX/TXT)</label>
                    <input type="text" id="file-path" 
                           placeholder="C:\laragon\www\LLM-AI-Agent\input\transkrip.pdf"
                           class="w-full border p-2 rounded">
                </div>

                <button id="generate-btn" class="bg-purple-500 text-white px-4 py-2 rounded">
                    Generate User Story
                </button>

                <p id="status" class="text-sm text-gray-500 mt-2"></p>
                <div id="result" class="mt-4"></div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('generate-btn');
        const input = document.getElementById('file-path');
        const status = document.getElementById('status');
        const result = document.getElementById('result');
        const csrfToken = "{{ csrf_token() }}";

        btn.addEventListener('click', async function () {
            const path = input.value.trim();
            if (!path) { status.textContent = 'Path file harus diisi'; return; }

            btn.disabled = true;
            status.textContent = 'Generate...';
            result.innerHTML = '';

            try {
                const res = await fetch('/userstory/generate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ file_path: path }),
                });

                const data = await res.json();
                if (!res.ok) {
                    status.textContent = 'Error: ' + (data.error || 'Unknown');
                    return;
                }

                status.textContent = 'Selesai: ' + data.total_user_stories + 
                    ' user story dari ' + data.total_qa_pairs + ' Q&A';

                result.innerHTML = data.user_stories.map(function (us) {
                    return '<div class="border p-4 mb-2 bg-gray-50 rounded">' +
                        '<h4 class="font-bold">' + us.id + ': ' + (us.title || '-') + '</h4>' +
                        '<p class="text-sm mt-1"><strong>Role:</strong> ' + us.role + '</p>' +
                        '<p class="text-sm"><strong>Goal:</strong> ' + us.goal + '</p>' +
                        '</div>';
                }).join('');
            } catch (e) {
                status.textContent = 'Error: ' + e.message;
            } finally {
                btn.disabled = false;
            }
        });
    });
    </script>
</x-app-layout>