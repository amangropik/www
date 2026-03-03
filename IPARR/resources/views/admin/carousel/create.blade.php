<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Gambar Slider') }}
            </h2>
            <a href="{{ route('admin.carousel.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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

                <form method="POST" action="{{ route('admin.carousel.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="image" :value="__('Pilih File Gambar (Wajib)')" />
                        <p class="text-xs text-gray-500 mb-2">Format yang didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2MB. Rekomendasi rasio lanskap (misal 1920x600 px).</p>
                        <input id="image" type="file" name="image" required class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-2">
                    </div>

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Judul Teks Utama (Opsional)')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" placeholder="Contoh: Selamat Datang Alumni" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="description" :value="__('Deskripsi Teks Kecil (Opsional)')" />
                        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Contoh: Mari rajut kembali silaturahmi..."></textarea>
                    </div>

                    <div class="mb-6 block mt-4">
                        <label for="is_active" class="inline-flex items-center">
                            <input id="is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" name="is_active" checked>
                            <span class="ml-2 text-sm text-gray-600 font-semibold">Aktifkan slider ini untuk ditampilkan di halaman depan</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end mt-4 pt-4 border-t border-gray-100">
                        <x-primary-button>
                            {{ __('Unggah Gambar') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>