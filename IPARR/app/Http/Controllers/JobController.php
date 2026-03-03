<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    // 1. Menampilkan daftar lowongan
    public function index()
    {
        // Ambil lowongan yang masih aktif, urutkan dari yang terbaru
        $jobs = Job::with('poster')
                    ->where('is_active', true)
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
                    
        return view('jobs.index', compact('jobs'));
    }

    // 2. Menampilkan form tambah lowongan (Semua alumni bisa)
    public function create()
    {
        return view('jobs.create');
    }

    // 3. Menyimpan lowongan ke database
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'required|string',
            'closing_date' => 'nullable|date',
        ]);

        // Simpan data
        Job::create([
            'posted_by' => Auth::id(),
            'company_name' => $request->company_name,
            'position' => $request->position,
            'location' => $request->location,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'salary_range' => $request->salary_range,
            'closing_date' => $request->closing_date,
            'apply_link' => $request->apply_link,
            'is_active' => true,
        ]);

        return redirect()->route('jobs.index')->with('success', 'Terima kasih! Informasi lowongan kerja berhasil dibagikan kepada sesama alumni.');
    }

    // 4. Menampilkan detail lowongan
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }
}