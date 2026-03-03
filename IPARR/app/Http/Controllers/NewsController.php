<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    // 1. Menampilkan daftar berita (Bisa diakses semua alumni yang login)
    public function index()
    {
        // Ambil berita yang dipublish, urutkan dari yang terbaru
$query = News::with('author')->orderBy('created_at', 'desc');
        
        // Jika user biasa (bukan admin), HANYA tampilkan yang berstatus 'published'
        if (Auth::user()->role !== 'admin') {
            $query->where('is_published', true);
        }

        $berita = $query->paginate(6);
        return view('berita.index', compact('berita'));
    }

    // 2. Menampilkan form tambah berita (Khusus Admin)
    public function create()
    {
        return view('berita.create');
    }

    // 3. Menyimpan berita ke database (Khusus Admin)
    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:berita,agenda',
            'content' => 'required',
            // image dibiarkan dulu agar sederhana
        ]);

        // Simpan ke database
        News::create([
            'author_id' => Auth::id(),
            'title' => $request->title,
            // Slug otomatis dibuat dari judul (contoh: "Reuni Akbar" -> "reuni-akbar-16789")
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
            'type' => $request->type,
            'event_date' => $request->event_date,
            'is_published' => true,
        ]);

        return redirect()->route('berita.index')->with('success', 'Informasi berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $berita = News::findOrFail($id);
        return view('berita.edit', compact('berita'));
    }

    // Menyimpan Perubahan (Khusus Admin)
    public function update(Request $request, $id)
    {
        $berita = News::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:berita,agenda',
            'content' => 'required',
        ]);

        $berita->update([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'event_date' => $request->event_date,
            // Cek apakah admin menceklis kotak "Sembunyikan"
            'is_published' => $request->has('is_hidden') ? false : true, 
        ]);

        return redirect()->route('berita.index')->with('success', 'Informasi berhasil diperbarui!');
    }

    // Menghapus Berita (Khusus Admin)
    public function destroy($id)
    {
        News::findOrFail($id)->delete();
        return redirect()->route('berita.index')->with('success', 'Informasi berhasil dihapus permanen.');
    }
}