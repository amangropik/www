<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lengkapi Profil Alumni IPARR') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Oops! Ada kesalahan:</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('alumni.profile.update') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="nisn" :value="__('NISN')" />
                            <x-text-input id="nisn" class="block mt-1 w-full" type="text" name="nisn" :value="old('nisn', $alumni->nisn ?? '')" />
                        </div>

                        <div>
                            <x-input-label for="nama_lengkap" :value="__('Nama Lengkap (Sesuai Ijazah)')" />
                            <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" :value="old('nama_lengkap', $alumni->nama_lengkap ?? '')" required autofocus />
                        </div>

                        <div>
                            <x-input-label for="tahun_lulus" :value="__('Tahun Lulus')" />
                            <x-text-input id="tahun_lulus" class="block mt-1 w-full" type="number" name="tahun_lulus" :value="old('tahun_lulus', $alumni->tahun_lulus ?? '')" required />
                        </div>

                        <div>
                            <x-input-label for="jurusan" :value="__('Jurusan Keahlian')" />
                            <select id="jurusan" name="jurusan" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="TKJ" {{ (old('jurusan', $alumni->jurusan ?? '') == 'TKJ') ? 'selected' : '' }}>Teknik Komputer dan Jaringan</option>
                                <option value="RPL" {{ (old('jurusan', $alumni->jurusan ?? '') == 'RPL') ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                                <option value="Akuntansi" {{ (old('jurusan', $alumni->jurusan ?? '') == 'Akuntansi') ? 'selected' : '' }}>Akuntansi</option>
                                </select>
                        </div>

                        <div>
                            <x-input-label for="no_telp" :value="__('Nomor WhatsApp')" />
                            <x-text-input id="no_telp" class="block mt-1 w-full" type="text" name="no_telp" :value="old('no_telp', $alumni->no_telp ?? '')" />
                        </div>

                        <div>
                            <x-input-label for="status_saat_ini" :value="__('Status Saat Ini')" />
                            <select id="status_saat_ini" name="status_saat_ini" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="bekerja" {{ (old('status_saat_ini', $alumni->status_saat_ini ?? '') == 'bekerja') ? 'selected' : '' }}>Bekerja</option>
                                <option value="kuliah" {{ (old('status_saat_ini', $alumni->status_saat_ini ?? '') == 'kuliah') ? 'selected' : '' }}>Kuliah</option>
                                <option value="wirausaha" {{ (old('status_saat_ini', $alumni->status_saat_ini ?? '') == 'wirausaha') ? 'selected' : '' }}>Wirausaha</option>
                                <option value="mencari_kerja" {{ (old('status_saat_ini', $alumni->status_saat_ini ?? '') == 'mencari_kerja') ? 'selected' : '' }}>Sedang Mencari Kerja</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="instansi_perusahaan" :value="__('Nama Tempat Kerja / Kampus (Jika Ada)')" />
                            <x-text-input id="instansi_perusahaan" class="block mt-1 w-full" type="text" name="instansi_perusahaan" :value="old('instansi_perusahaan', $alumni->instansi_perusahaan ?? '')" />
                        </div>

                        <div>
                            <x-input-label for="jabatan_jurusan" :value="__('Posisi Pekerjaan / Program Studi Kuliah')" />
                            <x-text-input id="jabatan_jurusan" class="block mt-1 w-full" type="text" name="jabatan_jurusan" :value="old('jabatan_jurusan', $alumni->jabatan_jurusan ?? '')" />
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="alamat" :value="__('Alamat Domisili Saat Ini')" />
                        <textarea id="alamat" name="alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('alamat', $alumni->alamat ?? '') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button class="ml-4">
                            {{ __('Simpan Profil') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>