<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil Kandidat Pengurus IPARR</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @foreach ($candidatesByPosition as $position => $candidates)
            <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b pb-2">Kandidat {{ $position }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                @foreach ($candidates as $candidate)
                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                        <h4 class="text-xl font-bold text-indigo-700 mb-2">{{ $candidate->name }}</h4>
                        <div class="mb-4">
                            <h5 class="font-semibold text-gray-900">Visi:</h5>
                            <p class="text-gray-600 italic">"{{ $candidate->vision }}"</p>
                        </div>
                        <div>
                            <h5 class="font-semibold text-gray-900">Misi:</h5>
                            <p class="text-gray-600 whitespace-pre-line">{{ $candidate->mission }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="text-center mt-12 pt-8 border-t border-gray-300">
            <p class="text-gray-600 mb-4">Sudah menentukan pilihan Anda untuk kemajuan almamater?</p>
            <a href="{{ route('voting.index') }}" class="px-8 py-4 bg-green-600 text-white font-bold rounded-lg shadow-lg hover:bg-green-700 text-lg transition animate-bounce inline-block">
                🗳️ Masuk ke Bilik Suara Sekarang
            </a>
        </div>
    </div>
</x-app-layout>