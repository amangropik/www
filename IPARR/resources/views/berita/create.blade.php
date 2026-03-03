<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pengumuman Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('berita.store') }}">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Judul Informasi')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus placeholder="Contoh: Undangan 3R Fest (Rasana Rasyidah Ramadhan)" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="type" :value="__('Jenis Pengumuman')" />
                            <select id="type" name="type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required onchange="toggleDateInput()">
                                <option value="berita" {{ old('type') == 'berita' ? 'selected' : '' }}>Berita / Pengumuman Umum</option>
                                <option value="agenda" {{ old('type') == 'agenda' ? 'selected' : '' }}>Agenda / Acara</option>
                            </select>
                        </div>

                        <div id="date_container" class="{{ old('type') == 'agenda' ? 'block' : 'hidden' }}">
                            <x-input-label for="event_date" :value="__('Tanggal Pelaksanaan (Hanya untuk Agenda)')" />
                            <x-text-input id="event_date" class="block mt-1 w-full" type="date" name="event_date" :value="old('event_date')" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="content" :value="__('Isi Pengumuman')" />
                        <textarea id="content" name="content" rows="6" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Tuliskan detail informasi di sini...">{{ old('content') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <a href="{{ route('berita.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">Batal</a>
                        <x-primary-button>
                            {{ __('Terbitkan Sekarang') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        function toggleDateInput() {
            var type = document.getElementById('type').value;
            var dateContainer = document.getElementById('date_container');
            if (type === 'agenda') {
                dateContainer.classList.remove('hidden');
                dateContainer.classList.add('block');
            } else {
                dateContainer.classList.remove('block');
                dateContainer.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>