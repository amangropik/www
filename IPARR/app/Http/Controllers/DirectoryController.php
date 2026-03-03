<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumni;

class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        // Memulai query ke tabel alumni
        $query = Alumni::query();

        // Jika ada input pencarian (nama atau tahun lulus)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('tahun_lulus', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
        }

        // Ambil data, urutkan dari lulusan terbaru, batasi 12 orang per halaman (pagination)
        $alumnis = $query->orderBy('tahun_lulus', 'desc')->paginate(12);

        return view('direktori.index', compact('alumnis'));
    }
}