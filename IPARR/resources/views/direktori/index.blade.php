<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Direktori Alumni') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                <form action="{{ route('direktori.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, angkatan, atau jurusan..." class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <x-primary-button type="submit">
                        {{ __('Cari') }}
                    </x-primary-button>
                    @if(request('search'))
                        <a href="{{ route('direktori.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition ease-in-out duration-150">Reset</a>
                    @endif
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($alumnis as $alumni)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-center w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full mb-4 mx-auto text-xl font-bold uppercase">
                            {{ substr($alumni->nama_lengkap, 0, 2) }}
                        </div>
                        <h3 class="text-lg font-semibold text-center text-gray-800 mb-1">{{ $alumni->nama_lengkap }}</h3>
                        <p class="text-sm text-center text-gray-500 mb-3">Angkatan {{ $alumni->tahun_lulus }} - {{ $alumni->jurusan }}</p>
                        
                        <div class="border-t pt-3 mt-3 text-sm text-gray-600 text-center">
                            @if($alumni->status_saat_ini == 'bekerja')
                                <span class="text-green-600 font-medium">💼 Bekerja</span><br>
                                {{ $alumni->instansi_perusahaan ?? '-' }}
                            @elseif($alumni->status_saat_ini == 'kuliah')
                                <span class="text-blue-600 font-medium">🎓 Kuliah</span><br>
                                {{ $alumni->instansi_perusahaan ?? '-' }}
                            @elseif($alumni->status_saat_ini == 'wirausaha')
                                <span class="text-orange-600 font-medium">🏪 Wirausaha</span>
                            @else
                                <span class="text-gray-500 font-medium">Sedang Mencari Peluang</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-6 rounded-lg text-center text-gray-500">
                        Tidak ada data alumni yang ditemukan.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $alumnis->links() }}
            </div>

        </div>
    </div>
</x-app-layout>