<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Kandidat Baru') }}
            </h2>
            <a href="{{ route('admin.candidates.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
                &larr; Kembali
            </a>
        </div>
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

                <form method="POST" action="{{ route('admin.candidates.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <x-input-label for="name" :value="__('Nama Lengkap (beserta Angkatan)')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required autofocus placeholder="Contoh: Ahmad Fauzi (Angkatan 2018)" />
                        </div>

                        <div>
                            <x-input-label for="position" :value="__('Posisi/Jabatan yang Dicalonkan')" />
                            <x-text-input id="position" class="block mt-1 w-full" type="text" name="position" required placeholder="Contoh: Ketua Umum / Wakil Ketua" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="vision" :value="__('Visi Kandidat')" />
                        <textarea id="vision" name="vision" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tuliskan visi singkat kandidat..."></textarea>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="mission" :value="__('Misi Kandidat')" />
                        <textarea id="mission" name="mission" rows="5" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="1. Misi pertama...&#10;2. Misi kedua..."></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            {{ __('Simpan Kandidat') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>