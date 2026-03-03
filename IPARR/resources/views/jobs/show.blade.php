<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Lowongan Pekerjaan') }}
            </h2>
            <a href="{{ route('jobs.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200">
                
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $job->position }}</h1>
                    <h2 class="text-xl text-indigo-600 font-semibold mb-4">{{ $job->company_name }}</h2>
                    
                    <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                        @if($job->location)
                            <div class="flex items-center">
                                <span class="mr-2">📍</span> {{ $job->location }}
                            </div>
                        @endif
                        
                        @if($job->salary_range)
                            <div class="flex items-center">
                                <span class="mr-2">💰</span> {{ $job->salary_range }}
                            </div>
                        @endif
                        
                        @if($job->closing_date)
                            <div class="flex items-center text-red-600 font-medium bg-red-50 px-3 py-1 rounded-full">
                                <span class="mr-2">⏳</span> Ditutup: {{ \Carbon\Carbon::parse($job->closing_date)->format('d M Y') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="prose max-w-none text-gray-800">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Deskripsi Pekerjaan:</h3>
                    <p class="whitespace-pre-line mb-6 text-gray-600">{{ $job->description }}</p>

                    @if($job->requirements)
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Persyaratan Khusus:</h3>
                        <p class="whitespace-pre-line mb-6 text-gray-600">{{ $job->requirements }}</p>
                    @endif
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="text-sm text-gray-500">
                        Diposting pada {{ $job->created_at->format('d M Y') }} oleh <span class="font-semibold text-gray-700">{{ $job->poster->name ?? 'Anonim' }}</span>
                    </div>
                    
                    @if($job->apply_link)
                        @php
                            // Logika cerdas pendeteksi Email atau URL
                            $applyUrl = filter_var($job->apply_link, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$job->apply_link : $job->apply_link;
                            // Tambahkan https:// jika user lupa mengetiknya di URL
                            if (!filter_var($job->apply_link, FILTER_VALIDATE_EMAIL) && !preg_match("~^(?:f|ht)tps?://~i", $job->apply_link)) {
                                $applyUrl = 'https://' . $job->apply_link;
                            }
                        @endphp
                        <a href="{{ $applyUrl }}" target="_blank" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Lamar Sekarang
                        </a>
                    @else
                        <button disabled class="px-6 py-3 bg-gray-300 text-gray-500 font-semibold rounded-lg cursor-not-allowed">
                            Cara Melamar Tidak Disediakan
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>