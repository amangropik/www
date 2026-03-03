<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;

class AdminCandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::orderBy('position')->get();
        return view('admin.candidates.index', compact('candidates'));
    }

    public function create()
    {
        return view('admin.candidates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
        ]);

        Candidate::create($request->all());

        return redirect()->route('admin.candidates.index')->with('success', 'Kandidat baru berhasil ditambahkan ke daftar pemilihan.');
    }

    public function destroy($id)
    {
        Candidate::findOrFail($id)->delete();
        return redirect()->route('admin.candidates.index')->with('success', 'Kandidat berhasil dihapus.');
    }
}