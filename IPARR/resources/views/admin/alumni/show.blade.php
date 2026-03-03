<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Profil Alumni') }}
            </h2>
            <a href="{{ route('admin.alumni.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <h3 class="text-2xl font-bold text-gray-800">{{ $alumni->nama_lengkap }}</h3>
                    <p class="text-gray-500">Lulusan Tahun {{ $alumni->tahun_lulus }} - Jurusan {{ $alumni->jurusan }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-lg font-semibold text-indigo-600 mb-3">Informasi Dasar</h4>
                        <table class="w-full text-sm text-left text-gray-600">
                            <tbody>
                                <tr class="border-b">
                                    <th class="py-2 w-1/3">NISN</th>
                                    <td class="py-2">: {{ $alumni->nisn ?? 'Belum diisi' }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-2">No. WhatsApp</th>
                                    <td class="py-2">: {{ $alumni->no_telp ?? 'Belum diisi' }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-2">Alamat Email</th>
                                    <td class="py-2">: {{ $alumni->user->email ?? 'Tidak ada akun' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-indigo-600 mb-3">Data Tracer Study</h4>
                        <table class="w-full text-sm text-left text-gray-600">
                            <tbody>
                                <tr class="border-b">
                                    <th class="py-2 w-1/3">Status Saat Ini</th>
                                    <td class="py-2">: 
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold uppercase">
                                            {{ str_replace('_', ' ', $alumni->status_saat_ini) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-2">Instansi/Kampus</th>
                                    <td class="py-2">: {{ $alumni->instansi_perusahaan ?? '-' }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-2">Jabatan/Prodi</th>
                                    <td class="py-2">: {{ $alumni->jabatan_jurusan ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Alamat Domisili</h4>
                    <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded border">
                        {{ $alumni->alamat ?? 'Belum ada data alamat.' }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>