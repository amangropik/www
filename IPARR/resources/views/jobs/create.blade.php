<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bagikan Informasi Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">

                <form method="POST" action="{{ route('jobs.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <x-input-label for="company_name" :value="__('Nama Perusahaan/Instansi')" />
                            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" required autofocus placeholder="Contoh: PT Maju Mundur" />
                        </div>

                        <div>
                            <x-input-label for="position" :value="__('Posisi Pekerjaan')" />
                            <x-text-input id="position" class="block mt-1 w-full" type="text" name="position" required placeholder="Contoh: IT Support / Guru" />
                        </div>

                        <div>
                            <x-input-label for="location" :value="__('Lokasi Penempatan')" />
                            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" placeholder="Contoh: Kuningan, Jawa Barat" />
                        </div>

                        <div>
                            <x-input-label for="salary_range" :value="__('Kisaran Gaji (Opsional)')" />
                            <x-text-input id="salary_range" class="block mt-1 w-full" type="text" name="salary_range" placeholder="Contoh: Rp 3.000.000 - Rp 5.000.000" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Deskripsi Pekerjaan')" />
                        <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Jelaskan detail pekerjaan..."></textarea>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="requirements" :value="__('Persyaratan (Opsional)')" />
                        <textarea id="requirements" name="requirements" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Contoh: Minimal lulusan SMK TKJ/RPL..."></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <x-input-label for="closing_date" :value="__('Batas Akhir Lamaran (Opsional)')" />
                            <x-text-input id="closing_date" class="block mt-1 w-full" type="date" name="closing_date" />
                        </div>

                        <div>
                            <x-input-label for="apply_link" :value="__('Link Form / Email HRD (Opsional)')" />
                            <x-text-input id="apply_link" class="block mt-1 w-full" type="text" name="apply_link" placeholder="Contoh: hrd@perusahaan.com atau link GForm" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            {{ __('Bagikan Lowongan') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>