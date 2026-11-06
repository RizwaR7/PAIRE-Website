<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $session->title }} — {{ $session->persona_name }} ({{ $session->topology }})
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div id="messages" class="mb-4 max-h-96 overflow-y-auto border p-4 bg-gray-50">
                    @foreach ($messages as $m)
                        <div class="mb-2">
                            <strong>{{ $m->role === 'user' ? 'You' : 'Persona' }}:</strong>
                            <span>{{ $m->message }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex gap-2">
                    <input type="text" id="chat-input" 
                           placeholder="Ketik pesan..." 
                           class="flex-1 border p-2 rounded">
                    <button id="send-btn" 
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                        Kirim
                    </button>
                </div>

                <p id="status" class="text-sm text-gray-500 mt-2"></p>
            </div>
        </div>
    </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sessionId = Number("{{ $session->id }}");
            const csrfToken = "{{ csrf_token() }}";
            const messagesDiv = document.getElementById('messages');
            const input = document.getElementById('chat-input');
            const btn = document.getElementById('send-btn');
            const status = document.getElementById('status');

            function append(role, text) {
                const div = document.createElement('div');
                div.className = 'mb-2';
                const strong = document.createElement('strong');
                strong.textContent = role + ': ';
                const span = document.createElement('span');
                span.textContent = text;
                div.appendChild(strong);
                div.appendChild(span);
                messagesDiv.appendChild(div);
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }

            btn.addEventListener('click', async function () {
                const message = input.value.trim();
                if (!message) return;

                append('You', message);
                input.value = '';
                btn.disabled = true;
                status.textContent = 'Menunggu response... (T3 bisa 15-30 detik)';

                try {
                    const res = await fetch('/sessions/' + sessionId + '/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ message: message }),
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        append('Error', data.error || 'Gagal');
                    } else {
                        append('Persona', data.response);
                        status.textContent = 'Latency: ' + data.latency_ms + 'ms';
                    }
                } catch (e) {
                    append('Error', e.message);
                    status.textContent = 'Error';
                } finally {
                    btn.disabled = false;
                }
            });

            input.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') btn.click();
            });
        });
    </script>
</x-app-layout>