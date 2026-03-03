<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumni;
use Illuminate\Support\Facades\Auth;

class AlumniProfileController extends Controller
{
    // Menampilkan halaman form profil
    public function edit()
    {
        // Mencari data alumni berdasarkan user yang sedang login
        $alumni = Alumni::where('user_id', Auth::id())->first();
        return view('alumni.profile', compact('alumni'));
    }

    // Menyimpan atau mengupdate data profil
    public function update(Request $request)
    {
        // Validasi data yang diinput
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tahun_lulus' => 'required|digits:4',
            'jurusan' => 'required|string',
            'status_saat_ini' => 'required|in:bekerja,kuliah,wirausaha,mencari_kerja',
        ]);

        // Update data jika sudah ada, atau buat baru jika belum ada
        Alumni::updateOrCreate(
            ['user_id' => Auth::id()], // Cari berdasarkan user_id
            [
                'nisn' => $request->nisn,
                'nama_lengkap' => $request->nama_lengkap,
                'tahun_lulus' => $request->tahun_lulus,
                'jurusan' => $request->jurusan,
                'no_telp' => $request->no_telp,
                'alamat' => $request->alamat,
                'status_saat_ini' => $request->status_saat_ini,
                'instansi_perusahaan' => $request->instansi_perusahaan,
                'jabatan_jurusan' => $request->jabatan_jurusan,
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}