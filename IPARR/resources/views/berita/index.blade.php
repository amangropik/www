<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Portal Informasi & Agenda') }}
            </h2>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('berita.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 transition">
                    + Buat Pengumuman
                </a>
            @endif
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
                @forelse ($berita as $item)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                        <div class="p-5 flex-grow">
                            <div class="flex justify-between items-start mb-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $item->type == 'agenda' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ strtoupper($item->type) }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ $item->content }}
                            </p>
                            @if($item->type == 'agenda' && $item->event_date)
                                <div class="bg-gray-50 p-2 rounded text-sm text-gray-700 border border-gray-100 mb-4">
                                    🗓️ <strong>Pelaksanaan:</strong> {{ \Carbon\Carbon::parse($item->event_date)->format('d F Y') }}
                                </div>
                            @endif
                        </div>
                    <div class="bg-gray-50 px-5 py-3 border-t border-gray-100 flex justify-between items-center">
                        <div class="text-xs text-gray-500">
                            Oleh: {{ $item->author->name ?? 'Admin' }}
                            @if(!$item->is_published)
                                <span class="ml-2 px-2 py-0.5 bg-red-100 text-red-700 rounded-full font-bold">Tersembunyi</span>
                            @endif
                        </div>
                        
                        @if(Auth::user()->role === 'admin')
                            <div class="flex gap-2">
                                <a href="{{ route('berita.edit', $item->id) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 hover:bg-yellow-200 rounded text-xs font-semibold transition">Edit</a>
                                <form action="{{ route('berita.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus informasi ini secara permanen?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded text-xs font-semibold transition">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-lg shadow-sm text-center border border-gray-200">
                        <div class="text-gray-400 mb-2 text-4xl">📭</div>
                        <h3 class="text-lg font-medium text-gray-900">Belum ada informasi</h3>
                        <p class="text-gray-500">Informasi terbaru seputar almamater dan kegiatan IPARR akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $berita->links() }}
            </div>

        </div>
    </div>
</x-app-layout>