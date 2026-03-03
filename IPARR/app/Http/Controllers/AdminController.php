<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumni;

class AdminController extends Controller
{
    public function indexAlumni()
    {
        // Mengambil semua data alumni beserta data user-nya (relasi)
        $alumnis = Alumni::with('user')->orderBy('tahun_lulus', 'desc')->get();

        return view('admin.alumni.index', compact('alumnis'));
    }

    public function show($id)
    {
        // Mencari data alumni berdasarkan ID. Jika tidak ada, otomatis muncul error 404.
        $alumni = \App\Models\Alumni::with('user')->findOrFail($id);
        
        return view('admin.alumni.show', compact('alumni'));
    }
}