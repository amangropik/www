<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Sistem Pemilihan Pengurus IPARR') }}
            </h2>
            <div class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-md text-sm font-medium border border-indigo-100">
                👤 Pemilih: {{ Auth::user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">✅ {{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">⚠️ {{ session('error') }}</span>
                </div>
            @endif

            @forelse ($candidatesByPosition as $position => $candidates)
                <div class="mb-10 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    
                    <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Pemilihan {{ $position }}</h3>
                        
                        @php $hasVotedForThis = array_key_exists($position, $userVotes); @endphp
                        
                        @if($hasVotedForThis)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                ✓ Anda Sudah Memilih
                            </span>
                        @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold animate-pulse">
                                Belum Memilih
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($candidates as $candidate)
                            <div class="border {{ $hasVotedForThis && $userVotes[$position] == $candidate->id ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-200' : 'border-gray-200 bg-gray-50' }} rounded-lg p-5 flex flex-col justify-between">
                                
                                <div>
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-16 h-16 bg-gray-300 rounded-full flex items-center justify-center text-xl font-bold text-gray-600 uppercase shadow-inner">
                                            {{ substr($candidate->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-gray-900">{{ $candidate->name }}</h4>
                                            <p class="text-sm text-gray-500">Kandidat {{ $position }}</p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <h5 class="text-sm font-semibold text-gray-700 mb-1">Visi:</h5>
                                        <p class="text-sm text-gray-600 italic">"{{ $candidate->vision }}"</p>
                                    </div>

                                    <div class="mb-4">
                                        <h5 class="text-sm font-semibold text-gray-700 mb-1">Misi:</h5>
                                        <p class="text-sm text-gray-600 whitespace-pre-line">{{ $candidate->mission }}</p>
                                    </div>
                                </div>

                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    @if($hasVotedForThis)
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-medium text-gray-500">Perolehan Suara Saat Ini:</span>
                                            <span class="text-lg font-bold text-indigo-600">{{ $candidate->votes_count }} Suara</span>
                                        </div>
                                    @else
                                        <form method="POST" action="{{ route('voting.store') }}" onsubmit="return confirm('Apakah Anda yakin ingin memilih {{ $candidate->name }} sebagai {{ $position }}? Pilihan tidak dapat diubah.');">
                                            @csrf
                                            <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                                            <input type="hidden" name="position" value="{{ $position }}">
                                            <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700 transition">
                                                Coblos {{ $candidate->name }}
                                            </button>
                                        </form>
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded-lg shadow-sm text-center border border-gray-200">
                    <p class="text-gray-500">Belum ada data kandidat pemilihan.</p>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>