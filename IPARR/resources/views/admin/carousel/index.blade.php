<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Slider Halaman Depan') }}
            </h2>
            <a href="{{ route('admin.carousel.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700 transition">
                + Tambah Gambar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">✅ {{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($carousels as $carousel)
                        <div class="border rounded-lg overflow-hidden shadow-sm flex flex-col">
                            <img src="{{ asset('storage/' . $carousel->image) }}" alt="Slider Image" class="w-full h-48 object-cover">
                            
                            <div class="p-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $carousel->title ?: '(Tanpa Judul)' }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $carousel->description ?: '(Tanpa Deskripsi)' }}</p>
                                
                                <div class="mt-auto flex justify-between items-center pt-4 border-t border-gray-100">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $carousel->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $carousel->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                    
                                    <form action="{{ route('admin.carousel.destroy', $carousel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            Belum ada gambar slider yang diunggah.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>