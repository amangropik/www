<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Portal Lowongan Kerja') }}
            </h2>
            <a href="{{ route('jobs.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 transition">
                + Bagikan Info Lowongan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($jobs as $job)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col hover:shadow-md transition">
                        <div class="flex-grow">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $job->position }}</h3>
                            <p class="text-indigo-600 font-medium text-sm mb-3">{{ $job->company_name }}</p>
                            
                            <div class="text-sm text-gray-600 mb-4 space-y-2">
                                <p class="flex items-center">
                                    <span class="mr-2">📍</span> {{ $job->location ?? 'Tidak disebutkan (Remote/Bebas)' }}
                                </p>
                                @if($job->salary_range)
                                <p class="flex items-center">
                                    <span class="mr-2">💰</span> {{ $job->salary_range }}
                                </p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-xs text-gray-500">
                                Oleh: {{ $job->poster->name ?? 'Anonim' }}
                            </span>
                            <a href="{{ route('jobs.show', $job->id) }}" class="text-indigo-600 text-sm font-semibold hover:underline">
                                Lihat Detail &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-lg shadow-sm text-center border border-gray-200">
                        <div class="text-gray-400 mb-2 text-4xl">💼</div>
                        <h3 class="text-lg font-medium text-gray-900">Belum ada lowongan</h3>
                        <p class="text-gray-500">Jadilah yang pertama membagikan peluang karir untuk sesama alumni!</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $jobs->links() }}
            </div>

        </div>
    </div>
</x-app-layout>