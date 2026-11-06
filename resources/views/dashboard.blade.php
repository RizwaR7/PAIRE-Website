<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('PAIRE Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        Selamat datang, {{ Auth::user()->name }}!
                    </h3>
                    <p class="text-gray-600">
                        PAIRE — Persona Agent & Interview Requirements Engine
                    </p>
                </div>
            </div>

            <!-- Menu Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="{{ route('sessions.index') }}" 
                   class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition p-6">
                    <div class="text-blue-500 text-3xl mb-3">💬</div>
                    <h4 class="text-lg font-semibold mb-1">Sessions</h4>
                    <p class="text-sm text-gray-600">
                        Kelola sesi wawancara dengan persona agent (T1/T2/T3)
                    </p>
                </a>

                <a href="{{ route('personas.index') }}" 
                   class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition p-6">
                    <div class="text-green-500 text-3xl mb-3">👤</div>
                    <h4 class="text-lg font-semibold mb-1">Personas</h4>
                    <p class="text-sm text-gray-600">
                        Lihat daftar persona yang tersedia
                    </p>
                </a>

                <a href="{{ route('userstory.index') }}" 
                   class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition p-6">
                    <div class="text-purple-500 text-3xl mb-3">📝</div>
                    <h4 class="text-lg font-semibold mb-1">User Story Generator</h4>
                    <p class="text-sm text-gray-600">
                        Generate user story dari transkrip wawancara
                    </p>
                </a>

                <a href="{{ route('knowledge.index') }}" 
                   class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition p-6">
                    <div class="text-yellow-500 text-3xl mb-3">📚</div>
                    <h4 class="text-lg font-semibold mb-1">Knowledge Base</h4>
                    <p class="text-sm text-gray-600">
                        Kelola knowledge base untuk RAG
                    </p>
                </a>

                <a href="{{ route('profile.edit') }}" 
                   class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition p-6">
                    <div class="text-red-500 text-3xl mb-3">⚙️</div>
                    <h4 class="text-lg font-semibold mb-1">Profile</h4>
                    <p class="text-sm text-gray-600">
                        Edit profil dan password
                    </p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>