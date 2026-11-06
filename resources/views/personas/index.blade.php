<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Personas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2 text-left">ID</th>
                            <th class="border p-2 text-left">Nama</th>
                            <th class="border p-2 text-left">Deskripsi</th>
                            <th class="border p-2 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($personas as $p)
                            <tr>
                                <td class="border p-2">{{ $p->id }}</td>
                                <td class="border p-2">{{ $p->name }}</td>
                                <td class="border p-2">{{ Str::limit($p->description, 80) }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('personas.show', $p->id) }}" class="text-blue-500">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>