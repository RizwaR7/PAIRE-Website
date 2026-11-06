<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $persona->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600 mb-4">{{ $persona->description }}</p>

                <h3 class="font-semibold text-lg mb-2">Identitas</h3>
                <ul class="list-disc ml-6 mb-4">
                    <li>Nama: {{ $personaData['identity']['name'] ?? '-' }}</li>
                    <li>Usia: {{ $personaData['identity']['age'] ?? '-' }}</li>
                    <li>Gender: {{ $personaData['identity']['gender'] ?? '-' }}</li>
                    <li>Pekerjaan: {{ $personaData['identity']['occupation'] ?? '-' }}</li>
                </ul>

                <h3 class="font-semibold text-lg mb-2">Background</h3>
                <p class="mb-4">{{ $personaData['background']['experience'] ?? '-' }}</p>

                <h3 class="font-semibold text-lg mb-2">Goals</h3>
                <ul class="list-disc ml-6 mb-4">
                    @foreach ($personaData['goals'] ?? [] as $g)
                        <li>{{ $g }}</li>
                    @endforeach
                </ul>

                <a href="{{ route('personas.index') }}" class="text-blue-500">← Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>