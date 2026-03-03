<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::latest()->get();
        return view('admin.carousel.index', compact('carousels'));
    }

    public function create()
    {
        return view('admin.carousel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $imagePath = '';

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->extension();
            
            // JALUR SUPER AMAN: Kita tentukan lokasi fisiknya secara paksa
            $destinationPath = storage_path('app/public/carousels');
            
            // Jika folder carousels belum ada, kita paksa buat foldernya
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Pindahkan file langsung tanpa lewat perantara Storage facade Laravel
            $file->move($destinationPath, $filename);
            
            // Simpan nama jalurnya untuk database
            $imagePath = 'carousels/' . $filename;
        } else {
            return back()->withErrors(['image' => 'File gambar rusak atau gagal dibaca oleh sistem.']);
        }

        Carousel::create([
            'image' => $imagePath,
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.carousel.index')->with('success', 'Gambar Slider berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $carousel = Carousel::findOrFail($id);
        
        // Hapus fisik gambarnya jika ada
        $filePath = storage_path('app/public/' . $carousel->image);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        
        $carousel->delete();

        return redirect()->route('admin.carousel.index')->with('success', 'Gambar Slider berhasil dihapus!');
    }
}