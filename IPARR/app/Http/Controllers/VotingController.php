<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VotingController extends Controller
{
    // 0. Menampilkan Halaman Profil (Masa Kampanye)
    public function profiles()
    {
        $candidatesByPosition = Candidate::orderBy('position')->get()->groupBy('position');
        return view('voting.profiles', compact('candidatesByPosition'));
    }

    // 1. Menampilkan halaman E-Voting dan Profil Kandidat
    public function index()
    {
        $candidatesByPosition = Candidate::withCount('votes')->get()->groupBy('position');
        $userVotes = Vote::where('user_id', Auth::id())->pluck('candidate_id', 'position')->toArray();

        return view('voting.index', compact('candidatesByPosition', 'userVotes'));
    }

    // 2. Merekam Suara (Voting)
    public function store(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'position' => 'required|string',
        ]);

        $userId = Auth::id();

        // Pengecekan Keamanan Ganda: Pastikan user belum pernah vote untuk posisi ini
        $hasVoted = Vote::where('user_id', $userId)
                        ->where('position', $request->position)
                        ->exists();

        if ($hasVoted) {
            return back()->with('error', 'Gagal: Anda sudah memberikan suara untuk posisi ' . $request->position . '. Satu akun hanya berlaku satu suara.');
        }

        // Jika aman, rekam suaranya ke database
        Vote::create([
            'user_id' => $userId,
            'candidate_id' => $request->candidate_id,
            'position' => $request->position,
        ]);

        return back()->with('success', 'Berhasil! Suara Anda untuk pemilihan ' . $request->position . ' telah terekam secara rahasia.');
    }
}
