<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Session Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('sessions.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">Judul</label>
                        <input type="text" name="title" required
                               class="w-full border p-2 rounded"
                               value="{{ old('title') }}">
                        @error('title') <p class="text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">Persona</label>
                        <select name="persona_id" required class="w-full border p-2 rounded">
                            <option value="">-- Pilih Persona --</option>
                            @foreach ($personas as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        @error('persona_id') <p class="text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">Topology</label>
                        <select name="topology" required class="w-full border p-2 rounded">
                            <option value="t1">T1 - Gemini Only</option>
                            <option value="t2">T2 - RAG</option>
                            <option value="t3">T3 - RAG + Moderator</option>
                        </select>
                    </div>

                    <button type="submit" 
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                        Buat Session
                    </button>
                    <a href="{{ route('sessions.index') }}" 
                       class="ml-2 text-gray-500">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>