<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Sessions</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('sessions.create') }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">
                    + Session Baru
                </a>

                <table class="w-full mt-4 border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2 text-left">ID</th>
                            <th class="border p-2 text-left">Title</th>
                            <th class="border p-2 text-left">Persona</th>
                            <th class="border p-2 text-left">Topology</th>
                            <th class="border p-2 text-left">Status</th>
                            <th class="border p-2 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sessions as $s)
                            <tr>
                                <td class="border p-2">{{ $s->id }}</td>
                                <td class="border p-2">{{ $s->title }}</td>
                                <td class="border p-2">{{ $s->persona_name }}</td>
                                <td class="border p-2">{{ $s->topology }}</td>
                                <td class="border p-2">{{ $s->status }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('sessions.chat', $s->id) }}" 
                                       class="text-blue-500">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="border p-2 text-center">Belum ada session</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>