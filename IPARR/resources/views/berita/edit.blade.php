<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pengumuman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <form method="POST" action="{{ route('berita.update', $berita->id) }}">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Judul Informasi')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ $berita->title }}" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="type" :value="__('Jenis Pengumuman')" />
                            <select id="type" name="type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="berita" {{ $berita->type == 'berita' ? 'selected' : '' }}>Berita Umum</option>
                                <option value="agenda" {{ $berita->type == 'agenda' ? 'selected' : '' }}>Agenda / Acara</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="event_date" :value="__('Tanggal Pelaksanaan (Jika Agenda)')" />
                            <x-text-input id="event_date" class="block mt-1 w-full" type="date" name="event_date" value="{{ $berita->event_date ? \Carbon\Carbon::parse($berita->event_date)->format('Y-m-d') : '' }}" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="content" :value="__('Isi Pengumuman')" />
                        <textarea id="content" name="content" rows="6" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ $berita->content }}</textarea>
                    </div>

                    <div class="mb-6 block mt-4">
                        <label for="is_hidden" class="inline-flex items-center">
                            <input id="is_hidden" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" name="is_hidden" {{ !$berita->is_published ? 'checked' : '' }}>
                            <span class="ml-2 text-sm font-semibold text-red-600">Sembunyikan postingan ini dari pengguna umum (Draft/Hide)</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('berita.index') }}" class="py-2 text-gray-600 hover:text-gray-900">Batal</a>
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>